<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $stats = [
                'teachers' => User::where('role', 'teacher')->count(),
                'students' => User::where('role', 'student')->count(),
                'courses' => Course::count(),
                'reviews' => Review::count(),
            ];

            $topCourses = Course::with('teacher')
                ->withAvg('reviews', 'rating')
                ->withCount('reviews', 'enrollments')
                ->orderByDesc('reviews_avg_rating')
                ->get();

            return view('dashboard-admin', compact('stats', 'topCourses'));
        }

        if ($user->isTeacher()) {
            $courses = Course::withCount(['enrollments', 'reviews'])
                ->where('teacher_id', $user->id)
                ->latest()
                ->get();

            return view('dashboard-teacher', compact('courses'));
        }

        $enrollments = Enrollment::with('course.teacher')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard-student', compact('enrollments'));
    }
}
