<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $topCourses = Course::with('teacher')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews', 'enrollments')
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->get();

        $mostViewedLessons = Lesson::with('section.course')
            ->orderByDesc('views_count')
            ->take(20)
            ->get();

        return view('admin.reports.index', compact('topCourses', 'mostViewedLessons'));
    }
}
