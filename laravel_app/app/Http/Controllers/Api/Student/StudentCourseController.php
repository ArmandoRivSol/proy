<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Mail\CourseCompletedMail;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudentCourseController extends Controller
{
    public function enrollments(Request $request): JsonResponse
    {
        $enrollments = Enrollment::with('course.teacher')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn (Enrollment $enrollment) => [
                'id' => $enrollment->id,
                'status' => $enrollment->status,
                'completed_at' => optional($enrollment->completed_at)?->toISOString(),
                'course' => [
                    'id' => $enrollment->course?->id,
                    'title' => $enrollment->course?->title,
                    'slug' => $enrollment->course?->slug,
                    'teacher' => $enrollment->course?->teacher?->name,
                ],
            ]);

        return response()->json([
            'enrollments' => $enrollments,
        ]);
    }

    public function show(Request $request, Course $course): JsonResponse
    {
        $course->load(['teacher', 'sections.lessons', 'reviews.user']);

        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('user_id', $request->user()->id)
            ->first();

        $progressMap = collect();

        if ($enrollment) {
            $lessonIds = $course->lessons()->pluck('lessons.id');

            $progressMap = LessonProgress::where('user_id', $request->user()->id)
                ->whereIn('lesson_id', $lessonIds)
                ->get()
                ->keyBy('lesson_id');
        }

        return response()->json([
            'course' => [
                'id' => $course->id,
                'title' => $course->title,
                'slug' => $course->slug,
                'description' => $course->description,
                'thumbnail' => $course->thumbnail,
                'thumbnail_url' => $course->thumbnail
                    ? url('/api/v1/thumbnails/' . basename($course->thumbnail))
                    : null,
                'teacher' => [
                    'name' => $course->teacher?->name,
                    'email' => $course->teacher?->email,
                    'specialty' => $course->teacher?->specialty,
                ],
                'enrolled' => (bool) $enrollment,
                'enrollment_status' => $enrollment?->status,
                'sections' => $course->sections
                    ->sortBy('sort_order')
                    ->values()
                    ->map(fn ($section) => [
                        'id' => $section->id,
                        'title' => $section->title,
                        'sort_order' => $section->sort_order,
                        'lessons' => $section->lessons
                            ->sortBy('sort_order')
                            ->values()
                            ->map(function ($lesson) use ($progressMap) {
                                $progress = $progressMap->get($lesson->id);

                                return [
                                    'id' => $lesson->id,
                                    'title' => $lesson->title,
                                    'sort_order' => $lesson->sort_order,
                                    'views_count' => $lesson->views_count,
                                    'is_unlocked' => (bool) ($progress?->is_unlocked),
                                    'is_completed' => (bool) ($progress?->is_completed),
                                ];
                            }),
                    ]),
                'reviews' => $course->reviews->map(fn ($review) => [
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'user' => $review->user?->name,
                ])->values(),
            ],
        ]);
    }

    public function enroll(Request $request, Course $course): JsonResponse
    {
        $user = $request->user();

        $enrollment = Enrollment::firstOrCreate([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ], [
            'status' => 'active',
        ]);

        if ($enrollment->wasRecentlyCreated) {
            $lessons = $course->sections()
                ->with('lessons')
                ->get()
                ->sortBy('sort_order')
                ->flatMap(fn ($section) => $section->lessons->sortBy('sort_order'))
                ->values();

            foreach ($lessons as $index => $lesson) {
                LessonProgress::firstOrCreate([
                    'user_id' => $user->id,
                    'lesson_id' => $lesson->id,
                ], [
                    'is_unlocked' => $index === 0,
                    'is_completed' => false,
                ]);
            }
        }

        return response()->json([
            'message' => 'Inscripción realizada correctamente.',
            'enrollment' => [
                'id' => $enrollment->id,
                'status' => $enrollment->status,
                'course_id' => $course->id,
                'user_id' => $user->id,
            ],
        ], $enrollment->wasRecentlyCreated ? 201 : 200);
    }

    public function lesson(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        abort_unless($lesson->section->course_id === $course->id, 404);

        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('user_id', $request->user()->id)
            ->first();

        abort_unless($enrollment, 403);

        $progress = LessonProgress::where('user_id', $request->user()->id)
            ->where('lesson_id', $lesson->id)
            ->first();

        abort_unless($progress && $progress->is_unlocked, 403, 'Debes completar las lecciones anteriores primero.');

        $lesson->increment('views_count');

        $orderedLessons = $course->sections()
            ->with('lessons')
            ->get()
            ->sortBy('sort_order')
            ->flatMap(fn ($section) => $section->lessons->sortBy('sort_order'))
            ->values();

        $currentIndex = $orderedLessons->search(fn ($item) => $item->id === $lesson->id);
        $nextLesson = $orderedLessons[$currentIndex + 1] ?? null;

        return response()->json([
            'lesson' => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'video_url' => $lesson->video_url,
                'content' => $lesson->content,
                'views_count' => $lesson->fresh()->views_count,
                'is_unlocked' => (bool) $progress->is_unlocked,
                'is_completed' => (bool) $progress->is_completed,
            ],
            'next_lesson' => $nextLesson ? [
                'id' => $nextLesson->id,
                'title' => $nextLesson->title,
            ] : null,
        ]);
    }

    public function completeLesson(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        abort_unless($lesson->section->course_id === $course->id, 404);

        $progress = LessonProgress::where('user_id', $request->user()->id)
            ->where('lesson_id', $lesson->id)
            ->firstOrFail();

        abort_unless($progress->is_unlocked, 403);

        $progress->update([
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        $orderedLessons = $course->sections()
            ->with('lessons')
            ->get()
            ->sortBy('sort_order')
            ->flatMap(fn ($section) => $section->lessons->sortBy('sort_order'))
            ->values();

        $currentIndex = $orderedLessons->search(fn ($item) => $item->id === $lesson->id);
        $nextLesson = $orderedLessons[$currentIndex + 1] ?? null;

        if ($nextLesson) {
            LessonProgress::where('user_id', $request->user()->id)
                ->where('lesson_id', $nextLesson->id)
                ->update([
                    'is_unlocked' => true,
                ]);
        }

        $totalLessons = $orderedLessons->count();

        $completedLessons = LessonProgress::where('user_id', $request->user()->id)
            ->whereIn('lesson_id', $orderedLessons->pluck('id'))
            ->where('is_completed', true)
            ->count();

        $completedCourse = false;
        $certificateData = null;

        if ($totalLessons > 0 && $completedLessons === $totalLessons) {
            Enrollment::where('user_id', $request->user()->id)
                ->where('course_id', $course->id)
                ->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);

            $certificate = Certificate::firstOrCreate([
                'user_id' => $request->user()->id,
                'course_id' => $course->id,
            ], [
                'code' => strtoupper(Str::random(12)),
                'issued_at' => now(),
                'file_path' => 'certificates/certificado-' . $course->id . '-' . $request->user()->id . '.svg',
            ]);

            $this->ensureCertificateFile($certificate, $course, $request->user());

            try {
                Mail::to($request->user()->email)
                    ->send(new CourseCompletedMail($request->user(), $course, $certificate));
            } catch (\Throwable $e) {
                report($e);
            }

            $completedCourse = true;

            $certificateData = [
                'code' => $certificate->code,
                'file_url' => $this->certificateUrl($certificate),
            ];
        }

        return response()->json([
            'message' => 'Lección marcada como completada.',
            'next_lesson' => $nextLesson ? [
                'id' => $nextLesson->id,
                'title' => $nextLesson->title,
            ] : null,
            'completed_course' => $completedCourse,
            'certificate' => $certificateData,
        ]);
    }

    public function storeReview(Request $request, Course $course): JsonResponse
    {
        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        abort_unless($enrollment->status === 'completed', 403);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10'],
        ]);

        $review = Review::updateOrCreate([
            'user_id' => $request->user()->id,
            'course_id' => $course->id,
        ], $data);

        return response()->json([
            'message' => 'Gracias por calificar el curso.',
            'review' => [
                'id' => $review->id,
                'rating' => $review->rating,
                'comment' => $review->comment,
            ],
        ]);
    }

    public function certificate(Request $request, Course $course): JsonResponse
    {
        $certificate = Certificate::where('course_id', $course->id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $this->ensureCertificateFile($certificate, $course, $request->user());

        return response()->json([
            'certificate' => [
                'code' => $certificate->code,
                'issued_at' => optional($certificate->issued_at)?->toISOString(),
                'file_path' => $certificate->file_path,
                'file_url' => $this->certificateUrl($certificate),
            ],
        ]);
    }

    public function certificates(Request $request): JsonResponse
    {
        $certificates = Certificate::with('course')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(function (Certificate $certificate) use ($request) {
                if ($certificate->course) {
                    $this->ensureCertificateFile($certificate, $certificate->course, $request->user());
                }

                return [
                    'id' => $certificate->id,
                    'code' => $certificate->code,
                    'issued_at' => optional($certificate->issued_at)?->toISOString(),
                    'course' => $certificate->course?->title,
                    'file_url' => $this->certificateUrl($certificate),
                ];
            });

        return response()->json([
            'certificates' => $certificates,
        ]);
    }

    protected function certificateUrl(Certificate $certificate): string
    {
        return url('/api/v1/certificates/files/' . basename($certificate->file_path));
    }

    protected function ensureCertificateFile(Certificate $certificate, Course $course, $user): void
    {
        if (! $certificate->file_path) {
            $certificate->file_path = 'certificates/certificado-' . $course->id . '-' . $user->id . '.svg';
            $certificate->save();
        }

        if (! Storage::disk('public')->exists($certificate->file_path)) {
            $svg = view('student.certificates.svg', [
                'certificate' => $certificate,
                'course' => $course,
                'user' => $user,
            ])->render();

            Storage::disk('public')->put($certificate->file_path, $svg);
        }
    }
}