<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Section;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeacherCourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $courses = Course::where('teacher_id', $request->user()->id)
            ->with('sections.lessons')
            ->withCount(['enrollments', 'reviews'])
            ->latest()
            ->get()
            ->map(fn (Course $course) => [
                'id' => $course->id,
                'title' => $course->title,
                'slug' => $course->slug,
                'description' => $course->description,
                'thumbnail_url' => $course->thumbnail_url,
                'is_published' => (bool) $course->is_published,
                'enrollments_count' => $course->enrollments_count,
                'reviews_count' => $course->reviews_count,
                'sections_count' => $course->sections->count(),
            ]);

        return response()->json(['courses' => $courses]);
    }

    public function show(Request $request, Course $course): JsonResponse
    {
        abort_unless($course->teacher_id === $request->user()->id, 403);

        $course->load('sections.lessons');
        $course->loadCount(['enrollments', 'reviews']);

        return response()->json([
            'course' => [
                'id' => $course->id,
                'title' => $course->title,
                'slug' => $course->slug,
                'description' => $course->description,
                'thumbnail_url' => $course->thumbnail_url,
                'is_published' => (bool) $course->is_published,
                'enrollments_count' => $course->enrollments_count,
                'reviews_count' => $course->reviews_count,
                'sections' => $course->sections->map(fn ($section) => [
                    'id' => $section->id,
                    'title' => $section->title,
                    'sort_order' => $section->sort_order,
                    'lessons' => $section->lessons->sortBy('sort_order')->values()->map(fn ($lesson) => [
                        'id' => $lesson->id,
                        'title' => $lesson->title,
                        'video_url' => $lesson->video_url,
                        'content' => $lesson->content,
                        'sort_order' => $lesson->sort_order,
                        'views_count' => $lesson->views_count,
                        'thumbnail_url' => $lesson->thumbnail_url,
                        'video_source' => $lesson->video_source,
                        'is_native_video' => $lesson->is_native_video,
                    ]),
                ])->values(),
            ],
        ]);
    }

    public function addSection(Request $request, Course $course): JsonResponse
    {
        abort_unless($course->teacher_id === $request->user()->id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $order = ((int) $course->sections()->max('sort_order')) + 1;

        $section = $course->sections()->create([
            'title' => $data['title'],
            'sort_order' => $order,
        ]);

        return response()->json([
            'message' => 'Sección agregada.',
            'section' => [
                'id' => $section->id,
                'title' => $section->title,
                'sort_order' => $section->sort_order,
            ],
        ], 201);
    }

    public function addLesson(Request $request, Section $section): JsonResponse
    {
        abort_unless($section->course->teacher_id === $request->user()->id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'video_url' => ['required', 'url'],
            'content' => ['nullable', 'string'],
        ]);

        $order = ((int) $section->lessons()->max('sort_order')) + 1;

        $lesson = $section->lessons()->create([
            'title' => $data['title'],
            'video_url' => $data['video_url'],
            'content' => $data['content'] ?? null,
            'sort_order' => $order,
            'views_count' => 0,
        ]);

        return response()->json([
            'message' => 'Lección agregada.',
            'lesson' => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'video_url' => $lesson->video_url,
                'content' => $lesson->content,
                'sort_order' => $lesson->sort_order,
            ],
        ], 201);
    }
}
