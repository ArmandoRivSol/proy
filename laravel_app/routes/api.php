<?php

use App\Http\Controllers\Api\Admin\AdminCourseController;
use App\Http\Controllers\Api\Admin\AdminReportController;
use App\Http\Controllers\Api\Admin\AdminTeacherController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\Student\StudentCourseController;
use App\Http\Controllers\Api\Teacher\TeacherCourseController;
use App\Models\Certificate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::prefix('v1')->group(function () {
    Route::get('/thumbnails/{filename}', function ($filename) {
        $filename = basename($filename);
        $path = 'thumbnails/' . $filename;
    
        if (! Storage::disk('public')->exists($path)) {
            return response()->json([
                'message' => 'Miniatura no encontrada.',
                'path' => $path,
            ], 404);
        }
    
        return Storage::disk('public')->response($path);
    });

    /*
    |--------------------------------------------------------------------------
    | Ruta de prueba
    |--------------------------------------------------------------------------
    | Sirve para verificar si Laravel está leyendo este archivo api.php.
    | Prueba en navegador:
    | https://mediumturquoise-meerkat-928450.hostingersite.com/api/v1/test-api
    */

    Route::get('/test-api', function () {
        return response()->json([
            'message' => 'API EduNova funcionando correctamente.',
        ]);
    });

    /*
    |--------------------------------------------------------------------------
    | Avatares públicos
    |--------------------------------------------------------------------------
    | Evita depender de public/storage en Hostinger.
    */

    Route::get('/avatars/{filename}', function ($filename) {
        $filename = basename($filename);
        $path = 'avatars/' . $filename;

        if (! Storage::disk('public')->exists($path)) {
            return response()->json([
                'message' => 'Avatar no encontrado.',
                'path' => $path,
            ], 404);
        }

        return Storage::disk('public')->response($path);
    });

    /*
    |--------------------------------------------------------------------------
    | Certificados públicos
    |--------------------------------------------------------------------------
    | URL esperada:
    | /api/v1/certificates/files/certificado-1-3.svg
    */

    Route::get('/certificates/files/{filename}', function ($filename) {
        $filename = basename($filename);
        $path = 'certificates/' . $filename;

        /*
        |--------------------------------------------------------------------------
        | Si el archivo no existe físicamente, intentamos regenerarlo desde BD
        |--------------------------------------------------------------------------
        */

        if (! Storage::disk('public')->exists($path)) {
            $certificate = Certificate::with(['course', 'user'])
                ->where('file_path', $path)
                ->orWhere('file_path', 'like', '%' . $filename)
                ->first();

            if ($certificate && $certificate->course && $certificate->user) {
                if (! $certificate->file_path) {
                    $certificate->file_path = $path;
                    $certificate->save();
                }

                $svg = view('student.certificates.svg', [
                    'certificate' => $certificate,
                    'course' => $certificate->course,
                    'user' => $certificate->user,
                ])->render();

                Storage::disk('public')->put($path, $svg);
            }
        }

        if (! Storage::disk('public')->exists($path)) {
            return response()->json([
                'message' => 'Certificado no encontrado.',
                'path' => $path,
                'expected_url' => url('/api/v1/certificates/files/' . $filename),
            ], 404);
        }

        return response(Storage::disk('public')->get($path), 200)
            ->header('Content-Type', 'image/svg+xml; charset=UTF-8');
    });

    /*
    |--------------------------------------------------------------------------
    | Rutas públicas de autenticación
    |--------------------------------------------------------------------------
    */

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);

    /*
    |--------------------------------------------------------------------------
    | Rutas públicas de cursos
    |--------------------------------------------------------------------------
    */

    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{course}', [CourseController::class, 'show']);
    Route::get('/certificates/verify/{code}', [CourseController::class, 'verifyCertificate']);

    /*
    |--------------------------------------------------------------------------
    | Rutas protegidas
    |--------------------------------------------------------------------------
    */

    Route::middleware('api.auth')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Usuario autenticado
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/me/avatar', [AuthController::class, 'updateAvatar']);

        Route::get('/me', [ProfileController::class, 'show']);
        Route::put('/me', [ProfileController::class, 'update']);
        Route::put('/me/password', [ProfileController::class, 'updatePassword']);
        Route::get('/dashboard', [ProfileController::class, 'dashboard']);

        /*
        |--------------------------------------------------------------------------
        | Alumno
        |--------------------------------------------------------------------------
        */

        Route::middleware('role:student')->prefix('student')->group(function () {
            Route::get('/enrollments', [StudentCourseController::class, 'enrollments']);

            Route::get('/courses/{course}', [StudentCourseController::class, 'show']);
            Route::post('/courses/{course}/enroll', [StudentCourseController::class, 'enroll']);

            Route::get('/courses/{course}/lessons/{lesson}', [StudentCourseController::class, 'lesson']);
            Route::post('/courses/{course}/lessons/{lesson}/complete', [StudentCourseController::class, 'completeLesson']);

            Route::post('/courses/{course}/review', [StudentCourseController::class, 'storeReview']);

            Route::get('/courses/{course}/certificate', [StudentCourseController::class, 'certificate']);
            Route::get('/certificates', [StudentCourseController::class, 'certificates']);
        });

        /*
        |--------------------------------------------------------------------------
        | Docente
        |--------------------------------------------------------------------------
        */

        Route::middleware('role:teacher')->prefix('teacher')->group(function () {
            Route::get('/courses', [TeacherCourseController::class, 'index']);
            Route::get('/courses/{course}', [TeacherCourseController::class, 'show']);

            Route::post('/courses/{course}/sections', [TeacherCourseController::class, 'addSection']);
            Route::post('/sections/{section}/lessons', [TeacherCourseController::class, 'addLesson']);
        });

        /*
        |--------------------------------------------------------------------------
        | Administrador
        |--------------------------------------------------------------------------
        */

        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::get('/teachers', [AdminTeacherController::class, 'index']);
            Route::post('/teachers', [AdminTeacherController::class, 'store']);

            Route::get('/courses', [AdminCourseController::class, 'index']);
            Route::post('/courses', [AdminCourseController::class, 'store']);

            Route::get('/reports', [AdminReportController::class, 'index']);
        });
    });
});