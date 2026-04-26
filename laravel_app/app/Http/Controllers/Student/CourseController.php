<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Mail\CourseCompletedMail;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function show(Course $course): View
    {
        $course->loadMissing([
            'teacher',
            'sections.lessons',
            'reviews.user',
        ]);

        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($enrollment) {
            $this->ensureProgressRows($course, auth()->id());
        }

        $progressMap = LessonProgress::where('user_id', auth()->id())
            ->whereIn('lesson_id', $course->lessons()->pluck('id'))
            ->get()
            ->keyBy('lesson_id');

        return view('student.courses.show', compact('course', 'enrollment', 'progressMap'));
    }

    public function enroll(Course $course): RedirectResponse
    {
        $user = auth()->user();

        $enrollment = Enrollment::firstOrCreate([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ], [
            'status' => 'active',
        ]);

        $this->ensureProgressRows($course, $user->id);

        return redirect()->route('student.courses.show', $course)->with('success', 'Ya estás inscrito en este curso.');
    }

    public function lesson(Course $course, Lesson $lesson): View|RedirectResponse
    {
        abort_unless(optional($lesson->section)->course_id === $course->id, 404);

        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('user_id', auth()->id())
            ->first();
        abort_unless($enrollment, 403);

        $this->ensureProgressRows($course, auth()->id());

        $progress = LessonProgress::where('user_id', auth()->id())
            ->where('lesson_id', $lesson->id)
            ->first();
        abort_unless($progress && $progress->is_unlocked, 403, 'Debes completar las lecciones anteriores primero.');

        $lesson->increment('views_count');

        $orderedLessons = $this->orderedLessons($course);
        $currentIndex = $orderedLessons->search(fn ($item) => (int) $item->id === (int) $lesson->id);
        $nextLesson = ($currentIndex !== false) ? ($orderedLessons->get($currentIndex + 1)) : null;

        return view('student.lessons.show', compact('course', 'lesson', 'progress', 'nextLesson'));
    }

    public function completeLesson(Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless(optional($lesson->section)->course_id === $course->id, 404);

        $this->ensureProgressRows($course, auth()->id());

        $progress = LessonProgress::where('user_id', auth()->id())
            ->where('lesson_id', $lesson->id)
            ->firstOrFail();
        abort_unless($progress->is_unlocked, 403);

        $progress->update([
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        $orderedLessons = $this->orderedLessons($course);

        $currentIndex = $orderedLessons->search(fn ($item) => (int) $item->id === (int) $lesson->id);
        $nextLesson = ($currentIndex !== false) ? ($orderedLessons->get($currentIndex + 1)) : null;

        if ($nextLesson) {
            LessonProgress::where('user_id', auth()->id())
                ->where('lesson_id', $nextLesson->id)
                ->update(['is_unlocked' => true]);
        }

        $totalLessons = $orderedLessons->count();
        $completedLessons = LessonProgress::where('user_id', auth()->id())
            ->whereIn('lesson_id', $orderedLessons->pluck('id'))
            ->where('is_completed', true)
            ->count();

        if ($totalLessons > 0 && $completedLessons === $totalLessons) {
            Enrollment::where('user_id', auth()->id())
                ->where('course_id', $course->id)
                ->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);

            $certificate = Certificate::firstOrCreate([
                'user_id' => auth()->id(),
                'course_id' => $course->id,
            ], [
                'code' => strtoupper(Str::random(12)),
                'issued_at' => now(),
                'file_path' => 'certificates/certificado-'.$course->id.'-'.auth()->id().'.svg',
            ]);

            if (! Storage::disk('public')->exists($certificate->file_path)) {
                $svg = view('student.certificates.svg', [
                    'certificate' => $certificate,
                    'course' => $course,
                    'user' => auth()->user(),
                ])->render();

                Storage::disk('public')->put($certificate->file_path, $svg);
            }

            try {
                Mail::to(auth()->user()->email)->send(new CourseCompletedMail(auth()->user(), $course, $certificate));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return back()->with('success', 'Lección marcada como completada.');
    }

    public function reviewForm(Course $course): View
    {
        $enrollment = Enrollment::where('course_id', $course->id)->where('user_id', auth()->id())->firstOrFail();
        abort_unless($enrollment->status === 'completed', 403);

        return view('student.reviews.create', compact('course'));
    }

    public function storeReview(Request $request, Course $course): RedirectResponse
    {
        $enrollment = Enrollment::where('course_id', $course->id)->where('user_id', auth()->id())->firstOrFail();
        abort_unless($enrollment->status === 'completed', 403);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10'],
        ]);

        Review::updateOrCreate([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
        ], $data);

        return redirect()->route('student.courses.show', $course)->with('success', 'Gracias por calificar el curso.');
    }

    public function certificate(Course $course): View
    {
        $certificate = Certificate::where('course_id', $course->id)->where('user_id', auth()->id())->firstOrFail();
        return view('student.certificates.show', compact('course', 'certificate'));
    }

    public function downloadCertificate(Course $course)
    {
        $certificate = Certificate::where('course_id', $course->id)->where('user_id', auth()->id())->firstOrFail();
        return Storage::disk('public')->download($certificate->file_path, 'certificado-'.$course->slug.'.svg');
    }

    protected function orderedLessons(Course $course)
    {
        return $course->sections()
            ->with('lessons')
            ->get()
            ->sortBy('sort_order')
            ->flatMap(fn ($section) => $section->lessons->sortBy('sort_order'))
            ->values();
    }

    protected function ensureProgressRows(Course $course, int $userId): void
    {
        $lessons = $this->orderedLessons($course);

        foreach ($lessons as $index => $lesson) {
            LessonProgress::firstOrCreate([
                'user_id' => $userId,
                'lesson_id' => $lesson->id,
            ], [
                'is_unlocked' => $index === 0,
                'is_completed' => false,
            ]);
        }
    }
}
