<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\JsonResponse;

class AdminReportController extends Controller
{
    public function index(): JsonResponse
    {
        $topCourses = Course::with('teacher')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews', 'enrollments')
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->get()
            ->map(fn (Course $course) => [
                'id' => $course->id,
                'title' => $course->title,
                'teacher' => $course->teacher?->name,
                'average_rating' => round((float) $course->reviews_avg_rating, 1),
                'reviews_count' => $course->reviews_count,
                'enrollments_count' => $course->enrollments_count,
            ]);

        $mostViewedLessons = Lesson::with('section.course')
            ->orderByDesc('views_count')
            ->take(20)
            ->get()
            ->map(fn (Lesson $lesson) => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'course' => $lesson->section?->course?->title,
                'views_count' => $lesson->views_count,
            ]);

        return response()->json([
            'top_courses' => $topCourses,
            'most_viewed_lessons' => $mostViewedLessons,
        ]);
    }
}
