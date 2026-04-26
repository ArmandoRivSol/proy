<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'user' => $this->userData($user, true),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'theme' => ['required', 'in:light,dark'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);
        $user->refresh();

        return response()->json([
            'message' => 'Perfil actualizado correctamente.',
            'user' => $this->userData($user),
        ]);
    }

    public function updatePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            return response()->json([
                'message' => 'La contraseña actual no coincide.',
            ], 422);
        }

        $request->user()->update([
            'password' => Hash::make($data['password']),
        ]);

        return response()->json([
            'message' => 'Contraseña actualizada correctamente.',
        ]);
    }

    public function dashboard(Request $request): JsonResponse
    {
        $user = $request->user();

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
                ->get()
                ->map(fn (Course $course) => [
                    'id' => $course->id,
                    'title' => $course->title,
                    'teacher' => $course->teacher?->name,
                    'reviews_count' => $course->reviews_count,
                    'enrollments_count' => $course->enrollments_count,
                    'average_rating' => round((float) $course->reviews_avg_rating, 1),
                ]);

            return response()->json([
                'role' => 'admin',
                'stats' => $stats,
                'top_courses' => $topCourses,
            ]);
        }

        if ($user->isTeacher()) {
            $courses = Course::withCount(['enrollments', 'reviews'])
                ->where('teacher_id', $user->id)
                ->latest()
                ->get()
                ->map(fn (Course $course) => [
                    'id' => $course->id,
                    'title' => $course->title,
                    'slug' => $course->slug,
                    'enrollments_count' => $course->enrollments_count,
                    'reviews_count' => $course->reviews_count,
                    'is_published' => (bool) $course->is_published,
                ]);

            return response()->json([
                'role' => 'teacher',
                'courses' => $courses,
            ]);
        }

        $enrollments = Enrollment::with('course.teacher')
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(fn (Enrollment $enrollment) => [
                'course_id' => $enrollment->course_id,
                'course' => $enrollment->course?->title,
                'teacher' => $enrollment->course?->teacher?->name,
                'status' => $enrollment->status,
                'completed_at' => optional($enrollment->completed_at)?->toISOString(),
            ]);

        return response()->json([
            'role' => 'student',
            'enrollments' => $enrollments,
        ]);
    }

    protected function userData(User $user, bool $includeCreatedAt = false): array
    {
        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'specialty' => $user->specialty,
            'theme' => $user->theme,
            'avatar' => $user->avatar,
            'avatar_url' => $user->avatar
                ? url('/api/v1/avatars/' . basename($user->avatar))
                : null,
        ];

        if ($includeCreatedAt) {
            $data['created_at'] = optional($user->created_at)?->toISOString();
        }

        return $data;
    }
}