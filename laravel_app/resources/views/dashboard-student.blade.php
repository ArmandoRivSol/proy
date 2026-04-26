@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Mis cursos</h1>
        <p class="text-secondary mb-0">Continúa exactamente donde te quedaste.</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-primary">Explorar cursos</a>
</div>
<div class="row g-4">
    @forelse($enrollments as $enrollment)
        @php $course = $enrollment->course; @endphp
        <div class="col-md-6">
            <div class="card border-0 shadow rounded-4 h-100 overflow-hidden">
                @if($course?->thumbnail_url)
                    <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" style="width:100%;height:220px;object-fit:cover;">
                @else
                    <div class="course-cover"></div>
                @endif
                <div class="card-body">
                    <h2 class="h5">{{ $course?->title ?? 'Curso sin título' }}</h2>
                    <p class="text-secondary mb-2">Profesor: {{ $course?->teacher?->name ?? 'Sin asignar' }}</p>
                    <span class="badge {{ $enrollment->status === 'completed' ? 'text-bg-success' : 'text-bg-warning' }}">{{ $enrollment->status === 'completed' ? 'Completado' : 'En progreso' }}</span>
                    <div class="mt-3">
                        @if($course)
                            <a href="{{ route('student.courses.show', $course) }}" class="btn btn-outline-primary btn-sm">Abrir curso</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Todavía no te has inscrito a ningún curso.</div></div>
    @endforelse
</div>
@endsection
