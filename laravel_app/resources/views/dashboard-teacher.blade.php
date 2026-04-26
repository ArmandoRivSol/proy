@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Panel de profesor</h1>
        <p class="text-secondary mb-0">Administra secciones y videos de tus cursos.</p>
    </div>
    <a href="{{ route('teacher.courses.index') }}" class="btn btn-primary">Gestionar contenido</a>
</div>
<div class="row g-4">
    @forelse($courses as $course)
        <div class="col-md-6">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body">
                    <h2 class="h5">{{ $course->title }}</h2>
                    <p class="text-secondary">{{ \Illuminate\Support\Str::limit($course->description, 130) }}</p>
                    <div class="d-flex gap-3 small">
                        <span>{{ $course->enrollments_count }} inscritos</span>
                        <span>{{ $course->reviews_count }} reseñas</span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Aún no tienes cursos asignados.</div></div>
    @endforelse
</div>
@endsection
