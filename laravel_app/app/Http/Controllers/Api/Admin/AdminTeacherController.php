<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeUserMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminTeacherController extends Controller
{
    public function index(): JsonResponse
    {
        $teachers = User::where('role', 'teacher')
            ->latest()
            ->get()
            ->map(fn (User $teacher) => [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'email' => $teacher->email,
                'specialty' => $teacher->specialty,
                'theme' => $teacher->theme,
                'created_at' => optional($teacher->created_at)?->toISOString(),
            ]);

        return response()->json(['teachers' => $teachers]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'specialty' => ['required', 'string', 'max:255'],
        ]);

        $plainPassword = 'Teach-'.Str::random(8);

        $teacher = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'specialty' => $data['specialty'],
            'role' => 'teacher',
            'theme' => 'light',
            'password' => Hash::make($plainPassword),
        ]);

        try {
            Mail::to($teacher->email)->send(new WelcomeUserMail($teacher, true, $plainPassword));
        } catch (\Throwable $e) {
        }

        return response()->json([
            'message' => 'Profesor creado correctamente.',
            'teacher' => [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'email' => $teacher->email,
                'specialty' => $teacher->specialty,
                'temporary_password' => $plainPassword,
            ],
        ], 201);
    }
}
