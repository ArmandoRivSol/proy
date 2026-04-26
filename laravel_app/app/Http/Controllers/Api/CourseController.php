<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use Illuminate\Http\JsonResponse;

class CourseController extends Controller
{
    public function index(): JsonResponse
    {
        $courses = Course::with('teacher')
            ->withCount('reviews', 'enrollments')
            ->withAvg('reviews', 'rating')
            ->where('is_published', true)
            ->latest()
            ->get()
            ->map(fn (Course $course) => [
                'id' => $course->id,
                'title' => $course->title,
                'slug' => $course->slug,
                'description' => $course->description,
                'thumbnail' => $course->thumbnail,
                'thumbnail_url' => $this->thumbnailUrl($course),
                'teacher' => [
                    'id' => $course->teacher?->id,
                    'name' => $course->teacher?->name,
                    'email' => $course->teacher?->email,
                    'specialty' => $course->teacher?->specialty,
                ],
                'reviews_count' => $course->reviews_count,
                'enrollments_count' => $course->enrollments_count,
                'average_rating' => round((float) $course->reviews_avg_rating, 1),
                'created_at' => optional($course->created_at)?->toISOString(),
            ]);

        return response()->json([
            'courses' => $courses,
        ]);
    }

    public function show(Course $course): JsonResponse
    {
        abort_unless($course->is_published, 404);

        $course->load(['teacher', 'sections.lessons', 'reviews.user']);
        $course->loadCount('reviews', 'enrollments');
        $course->loadAvg('reviews', 'rating');

        return response()->json([
            'course' => [
                'id' => $course->id,
                'title' => $course->title,
                'slug' => $course->slug,
                'description' => $course->description,
                'thumbnail' => $course->thumbnail,
                'thumbnail_url' => $this->thumbnailUrl($course),
                'teacher' => [
                    'id' => $course->teacher?->id,
                    'name' => $course->teacher?->name,
                    'email' => $course->teacher?->email,
                    'specialty' => $course->teacher?->specialty,
                ],
                'reviews_count' => $course->reviews_count,
                'enrollments_count' => $course->enrollments_count,
                'average_rating' => round((float) $course->reviews_avg_rating, 1),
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
                            ->map(fn ($lesson) => [
                                'id' => $lesson->id,
                                'title' => $lesson->title,
                                'sort_order' => $lesson->sort_order,
                                'views_count' => $lesson->views_count,
                            ]),
                    ]),
                'reviews' => $course->reviews->map(fn ($review) => [
                    'id' => $review->id,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'user' => $review->user?->name,
                    'created_at' => optional($review->created_at)?->toISOString(),
                ])->values(),
            ],
        ]);
    }

    public function verifyCertificate(string $code): JsonResponse
    {
        $certificate = Certificate::with(['user', 'course.teacher'])->where('code', $code)->first();

        if (! $certificate) {
            return response()->json([
                'message' => 'Certificado no encontrado.',
            ], 404);
        }

        return response()->json([
            'certificate' => [
                'code' => $certificate->code,
                'issued_at' => optional($certificate->issued_at)?->toISOString(),
                'student' => $certificate->user?->name,
                'student_email' => $certificate->user?->email,
                'course' => $certificate->course?->title,
                'teacher' => $certificate->course?->teacher?->name,
                'file_url' => $certificate->file_path
                    ? url('/api/v1/certificates/files/' . basename($certificate->file_path))
                    : null,
            ],
        ]);
    }

    protected function thumbnailUrl(Course $course): ?string
    {
        if (! $course->thumbnail) {
            return null;
        }

        return url('/api/v1/thumbnails/' . basename($course->thumbnail));
    }
}