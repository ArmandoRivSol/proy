@extends('layouts.app')
@section('content')
<h1 class="h3 mb-4">Reportes de comunidad</h1>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow rounded-4 h-100">
            <div class="card-body">
                <h2 class="h4 mb-3">Cursos mejor aceptados</h2>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Curso</th><th>Profesor</th><th>Promedio</th><th>Comentarios</th></tr></thead>
                        <tbody>
                        @forelse($topCourses as $course)
                            <tr>
                                <td>{{ $course->title }}</td>
                                <td>{{ $course->teacher->name }}</td>
                                <td>{{ number_format((float) $course->reviews_avg_rating, 1) }}</td>
                                <td>{{ $course->reviews_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Aún no hay reseñas.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow rounded-4 h-100">
            <div class="card-body">
                <h2 class="h4 mb-3">Lecciones más vistas</h2>
                <ul class="list-group list-group-flush">
                    @forelse($mostViewedLessons as $lesson)
                        <li class="list-group-item px-0 d-flex justify-content-between gap-2">
                            <span>{{ $lesson->title }}</span>
                            <strong>{{ $lesson->views_count }}</strong>
                        </li>
                    @empty
                        <li class="list-group-item px-0">Sin reproducciones todavía.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
