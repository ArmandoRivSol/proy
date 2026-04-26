<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminLessonController extends Controller
{
    public function store(Request $request, Section $section): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'video_url' => ['required', 'url'],
            'content' => ['nullable', 'string'],
        ]);

        $order = ((int) $section->lessons()->max('sort_order')) + 1;

        $lesson = $section->lessons()->create([
            'title' => $data['title'],
            'video_url' => $data['video_url'],
            'content' => $data['content'] ?? null,
            'sort_order' => $order,
            'views_count' => 0,
        ]);

        return response()->json([
            'message' => 'Lección agregada correctamente.',
            'lesson' => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'video_url' => $lesson->video_url,
                'content' => $lesson->content,
                'sort_order' => $lesson->sort_order,
            ],
        ], 201);
    }

    public function update(Request $request, Lesson $lesson): JsonResponse
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'video_url' => ['sometimes', 'required', 'url'],
            'content' => ['nullable', 'string'],
        ]);

        $lesson->update($data);

        return response()->json([
            'message' => 'Lección actualizada correctamente.',
            'lesson' => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'video_url' => $lesson->video_url,
                'content' => $lesson->content,
                'sort_order' => $lesson->sort_order,
            ],
        ]);
    }
}
