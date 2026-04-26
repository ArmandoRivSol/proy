@extends('layouts.app')
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow rounded-4 mb-4 overflow-hidden">
            @if($course->thumbnail_url)
                <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" style="width:100%;max-height:360px;object-fit:cover;">
            @endif
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div>
                        <h1 class="h3 mb-1">{{ $course->title }}</h1>
                        <p class="text-secondary mb-2">Profesor: {{ $course->teacher?->name ?? 'Sin asignar' }}</p>
                        <p class="mb-0">{{ $course->description }}</p>
                    </div>
                    @if(!$enrollment)
                        <form method="POST" action="{{ route('student.courses.enroll', $course) }}">
                            @csrf
                            <button class="btn btn-primary">Inscribirme</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        @forelse($course->sections as $section)
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body">
                    <h2 class="h5">{{ $section->sort_order }}. {{ $section->title }}</h2>
                    <div class="list-group mt-3">
                        @forelse($section->lessons as $lesson)
                            @php $progress = $progressMap->get($lesson->id); @endphp
                            <div class="list-group-item d-flex justify-content-between align-items-center rounded-3 mb-2 border gap-3">
                                <div>
                                    <strong>{{ $lesson->sort_order }}. {{ $lesson->title }}</strong>
                                    <div class="small text-secondary">
                                        @if($progress?->is_completed)
                                            Completada
                                        @elseif($progress?->is_unlocked)
                                            Disponible
                                        @else
                                            Bloqueada hasta completar la anterior
                                        @endif
                                    </div>
                                </div>
                                @if($enrollment && $progress && $progress->is_unlocked)
                                    <a href="{{ route('student.lessons.show', [$course, $lesson]) }}" class="btn btn-outline-primary btn-sm">Ver</a>
                                @else
                                    <button class="btn btn-outline-secondary btn-sm" disabled>Bloqueada</button>
                                @endif
                            </div>
                        @empty
                            <div class="list-group-item rounded-3 border">Esta sección todavía no tiene lecciones.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info">Este curso aún no tiene secciones o lecciones cargadas.</div>
        @endforelse
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow rounded-4">
            <div class="card-body p-4">
                <h2 class="h5">Comunidad</h2>
                <p class="text-secondary small">El alumno debe dejar calificación y comentario al terminar.</p>
                <ul class="list-group list-group-flush">
                    @forelse($course->reviews as $review)
                        <li class="list-group-item px-0">
                            <strong>{{ $review->user?->name ?? 'Alumno' }}</strong>
                            <div class="small text-warning">{{ str_repeat('★', (int) $review->rating) }}</div>
                            <div class="small text-secondary">{{ $review->comment }}</div>
                        </li>
                    @empty
                        <li class="list-group-item px-0">Aún no hay reseñas.</li>
                    @endforelse
                </ul>
                @if($enrollment && $enrollment->status === 'completed')
                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('student.reviews.create', $course) }}" class="btn btn-primary">Calificar curso</a>
                        <a href="{{ route('student.certificates.show', $course) }}" class="btn btn-outline-success">Ver reconocimiento</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
