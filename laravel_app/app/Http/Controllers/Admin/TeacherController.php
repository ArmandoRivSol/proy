<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeUserMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(): View
    {
        $teachers = User::where('role', 'teacher')->latest()->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create(): View
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request): RedirectResponse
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

        Mail::to($teacher->email)->send(new WelcomeUserMail($teacher, true, $plainPassword));

        return redirect()->route('admin.teachers.index')->with('success', 'Profesor creado y correo enviado.');
    }
}
