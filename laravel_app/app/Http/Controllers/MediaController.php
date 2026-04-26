<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function show(string $path)
    {
        $path = trim($path, '/');

        abort_if(str_contains($path, '..'), 404);

        if (Storage::disk('public')->exists($path)) {
            $fullPath = Storage::disk('public')->path($path);
            $mime = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';

            return response()->file($fullPath, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        $publicStoragePath = public_path('storage/'.$path);
        if (is_file($publicStoragePath)) {
            return response()->file($publicStoragePath, [
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        abort(404);
    }
}
