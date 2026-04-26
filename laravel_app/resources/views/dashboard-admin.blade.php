@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Panel de administrador</h1>
        <p class="text-secondary mb-0">Gestiona profesores, cursos, reseñas y estadísticas.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.teachers.create') }}" class="btn btn-outline-primary">Nuevo profesor</a>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">Nuevo curso</a>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach($stats as $label => $value)
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-secondary text-capitalize">{{ $label }}</div>
                    <div class="display-6 fw-bold">{{ $value }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card border-0 shadow rounded-4">
    <div class="card-body">
        <h2 class="h4 mb-3">Cursos mejor valorados</h2>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Curso</th><th>Profesor</th><th>Promedio</th><th>Reseñas</th><th>Inscritos</th></tr></thead>
                <tbody>
                @forelse($topCourses as $course)
                    <tr>
                        <td>{{ $course->title }}</td>
                        <td>{{ $course->teacher->name }}</td>
                        <td>{{ number_format((float) $course->reviews_avg_rating, 1) }}</td>
                        <td>{{ $course->reviews_count }}</td>
                        <td>{{ $course->enrollments_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Sin datos todavía.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
