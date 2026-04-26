<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate([
            'email' => 'luisangell8336@gmail.com',
        ], [
            'name' => 'Sparta 117',
            'password' => Hash::make('Sparta 117'),
            'role' => 'admin',
            'theme' => 'light',
        ]);

        $teacher = User::updateOrCreate([
            'email' => 'profesor@edunova.local',
        ], [
            'name' => 'María Torres',
            'password' => Hash::make('Profesor123!'),
            'role' => 'teacher',
            'theme' => 'light',
            'specialty' => 'Desarrollo Web',
        ]);

        $course = Course::firstOrCreate([
            'slug' => 'laravel-desde-cero-demo',
        ], [
            'title' => 'Laravel desde cero',
            'description' => 'Curso demo para probar la secuencia de lecciones, inscripción, avance y certificado.',
            'teacher_id' => $teacher->id,
            'is_published' => true,
        ]);

        $section1 = Section::firstOrCreate([
            'course_id' => $course->id,
            'sort_order' => 1,
        ], [
            'title' => 'Fundamentos',
        ]);

        $section2 = Section::firstOrCreate([
            'course_id' => $course->id,
            'sort_order' => 2,
        ], [
            'title' => 'Proyecto',
        ]);

        $section1->lessons()->firstOrCreate([
            'sort_order' => 1,
        ], [
            'title' => 'Introducción a Laravel',
            'video_url' => 'https://www.youtube.com/embed/ImtZ5yENzgE',
            'content' => 'Aquí comienza el recorrido por la plataforma.',
            'views_count' => 0,
        ]);

        $section1->lessons()->firstOrCreate([
            'sort_order' => 2,
        ], [
            'title' => 'Rutas y controladores',
            'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY',
            'content' => 'Aprende cómo organizar la lógica del proyecto.',
            'views_count' => 0,
        ]);

        $section2->lessons()->firstOrCreate([
            'sort_order' => 1,
        ], [
            'title' => 'Construyendo una vista final',
            'video_url' => 'https://www.youtube.com/embed/9xwazD5SyVg',
            'content' => 'Integramos todo en una experiencia lista para producción.',
            'views_count' => 0,
        ]);
    }
}
