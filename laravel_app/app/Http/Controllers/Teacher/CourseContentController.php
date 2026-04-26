<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseContentController extends Controller
{
    public function index(): View
    {
        $courses = Course::where('teacher_id', auth()->id())
            ->with('sections.lessons')
            ->latest()
            ->get();

        return view('teacher.courses.index', compact('courses'));
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        $request->merge([
            'is_published' => $request->boolean('is_published'),
        ]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'El nombre del curso es obligatorio.',
            'description.required' => 'La descripción del curso es obligatoria.',
            'thumbnail.image' => 'La portada debe ser una imagen.',
            'thumbnail.mimes' => 'La portada debe ser JPG, JPEG, PNG o WEBP.',
            'thumbnail.max' => 'La portada no debe pesar más de 5 MB.',
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $data['teacher_id'] = auth()->id();
        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(6));
        $data['is_published'] = $request->boolean('is_published');

        Course::create($data);

        return redirect()
            ->route('teacher.courses.index')
            ->with('success', 'Curso creado correctamente. Ahora puedes agregar secciones y lecciones.');
    }

    public function addSection(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->teacher_id === auth()->id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ], [
            'title.required' => 'El nombre de la sección es obligatorio.',
        ]);

        $order = ((int) $course->sections()->max('sort_order')) + 1;

        $course->sections()->create([
            'title' => $data['title'],
            'sort_order' => $order,
        ]);

        return back()->with('success', 'Sección agregada correctamente.');
    }

    public function addLesson(Request $request, Section $section): RedirectResponse
    {
        abort_unless($section->course->teacher_id === auth()->id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'video_url' => ['required', 'url', 'max:500'],
            'content' => ['nullable', 'string'],
        ], [
            'title.required' => 'El título de la lección es obligatorio.',
            'video_url.required' => 'La URL del video es obligatoria.',
            'video_url.url' => 'La URL del video no es válida.',
        ]);

        $order = ((int) $section->lessons()->max('sort_order')) + 1;

        $section->lessons()->create([
            'title' => $data['title'],
            'video_url' => $data['video_url'],
            'content' => $data['content'] ?? null,
            'sort_order' => $order,
            'views_count' => 0,
        ]);

        return back()->with('success', 'Lección agregada correctamente.');
    }
}