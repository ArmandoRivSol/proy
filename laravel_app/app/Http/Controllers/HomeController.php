<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $courses = Course::with('teacher')
            ->withCount('reviews', 'enrollments')
            ->where('is_published', true)
            ->latest()
            ->get();

        return view('welcome', compact('courses'));
    }
}
