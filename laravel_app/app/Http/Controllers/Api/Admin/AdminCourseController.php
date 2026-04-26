<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminCourseController extends Controller
{
    public function index(): JsonResponse
    {
        $courses = Course::query()
            ->with('teacher')
            ->withCount(['reviews', 'enrollments'])
            ->withAvg('reviews', 'rating')
            ->latest()
            ->get()
            ->map(function (Course $course) {
                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'slug' => $course->slug,
                    'description' => $course->description,
                    'thumbnail' => $course->thumbnail,
                    'thumbnail_url' => $course->thumbnail_url,
                    'is_published' => (bool) $course->is_published,
                    'teacher' => [
                        'id' => $course->teacher?->id,
                        'name' => $course->teacher?->name,
                        'email' => $course->teacher?->email,
                    ],
                    'reviews_count' => (int) $course->reviews_count,
                    'enrollments_count' => (int) $course->enrollments_count,
                    'average_rating' => round((float) ($course->reviews_avg_rating ?? 0), 1),
                ];
            })
            ->values();

        return response()->json([
            'courses' => $courses,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->merge([
            'is_published' => $request->boolean('is_published'),
        ]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'teacher_id' => ['required', 'exists:users,id'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course = Course::create($data);

        $course->load('teacher')
            ->loadCount(['reviews', 'enrollments'])
            ->loadAvg('reviews', 'rating');

        return response()->json([
            'message' => 'Curso creado correctamente.',
            'course' => [
                'id' => $course->id,
                'title' => $course->title,
                'slug' => $course->slug,
                'description' => $course->description,
                'thumbnail' => $course->thumbnail,
                'thumbnail_url' => $course->thumbnail_url,
                'is_published' => (bool) $course->is_published,
                'teacher' => [
                    'id' => $course->teacher?->id,
                    'name' => $course->teacher?->name,
                    'email' => $course->teacher?->email,
                ],
                'reviews_count' => (int) $course->reviews_count,
                'enrollments_count' => (int) $course->enrollments_count,
                'average_rating' => round((float) ($course->reviews_avg_rating ?? 0), 1),
            ],
        ], 201);
    }
}
