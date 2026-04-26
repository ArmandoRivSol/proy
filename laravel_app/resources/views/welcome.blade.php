@extends('layouts.app')

@section('content')
<section class="hero-card p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge text-bg-light mb-3">Plataforma original para aprender paso a paso</span>
            <h1 class="display-5 fw-bold mb-3">Aprende sin saltarte lecciones y termina con reconocimiento.</h1>
            <p class="lead text-secondary">EduNova está pensada para cursos en secuencia, reseñas obligatorias al finalizar y paneles separados para administrador, profesor y alumno.</p>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('register') }}" class="btn btn-light btn-lg">Comenzar</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Ya tengo cuenta</a>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="glass-panel p-4">
                <div class="d-flex justify-content-between"><span>Cursos publicados</span><strong>{{ $courses->count() }}</strong></div>
                <hr>
                <div class="d-flex justify-content-between"><span>Progreso secuencial</span><strong>Activo</strong></div>
                <hr>
                <div class="d-flex justify-content-between"><span>Reconocimiento final</span><strong>Sí</strong></div>
            </div>
        </div>
    </div>
</section>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h3 mb-0">Cursos disponibles</h2>
    <span class="text-secondary">Responsive para web y móvil</span>
</div>

<div class="row g-4">
    @forelse($courses as $course)
        <div class="col-md-6 col-xl-4">
            <div class="card shadow-sm h-100 border-0 rounded-4 overflow-hidden">
                @if($course->thumbnail_url)
                    <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" style="width:100%;height:220px;object-fit:cover;">
                @else
                    <div class="course-cover"></div>
                @endif
                <div class="card-body">
                    <h3 class="h5">{{ $course->title }}</h3>
                    <p class="text-secondary small mb-2">Profesor: {{ $course->teacher?->name ?? 'Sin asignar' }}</p>
                    <p class="text-secondary">{{ \Illuminate\Support\Str::limit($course->description, 120) }}</p>
                </div>
                <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <span class="badge text-bg-primary">{{ $course->reviews_count }} reseñas</span>
                    @auth
                        @if(auth()->user()->isStudent())
                            <a href="{{ route('student.courses.show', $course) }}" class="btn btn-primary btn-sm">Ver curso</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm">Ir al panel</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Entrar</a>
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Todavía no hay cursos publicados.</div></div>
    @endforelse
</div>
@endsection
