@extends('layouts.app')
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow rounded-4 overflow-hidden">
            <div class="bg-dark">
                @if($lesson->is_native_video && $lesson->video_url)
                    <video controls playsinline preload="metadata" poster="{{ $lesson->thumbnail_url }}" style="width:100%;height:auto;display:block;max-height:70vh;background:#000;">
                        <source src="{{ $lesson->video_url }}" type="{{ $lesson->mime_type ?: 'video/mp4' }}">
                        Tu navegador no soporta la reproducción de video.
                    </video>
                @elseif($lesson->video_url)
                    <div class="ratio ratio-16x9 bg-dark">
                        <iframe src="{{ $lesson->video_url }}" allowfullscreen></iframe>
                    </div>
                @else
                    <div class="ratio ratio-16x9 d-flex align-items-center justify-content-center text-white">
                        <span>Esta lección aún no tiene video.</span>
                    </div>
                @endif
            </div>
            <div class="card-body p-4">
                <h1 class="h3">{{ $lesson->title }}</h1>
                <p class="text-secondary">{{ $lesson->content }}</p>
                <div class="d-flex gap-2 flex-wrap">
                    @if(!$progress->is_completed)
                        <form method="POST" action="{{ route('student.lessons.complete', [$course, $lesson]) }}">
                            @csrf
                            <button class="btn btn-primary">Marcar como completada</button>
                        </form>
                    @else
                        <span class="badge text-bg-success align-self-center">Ya completaste esta lección</span>
                    @endif
                    @if($nextLesson)
                        <a href="{{ route('student.lessons.show', [$course, $nextLesson]) }}" class="btn btn-outline-primary">Siguiente lección</a>
                    @endif
                    <a href="{{ route('student.courses.show', $course) }}" class="btn btn-outline-secondary">Volver al curso</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow rounded-4">
            <div class="card-body p-4">
                <h2 class="h5">Regla de avance</h2>
                <p class="text-secondary mb-0">No puedes saltarte lecciones. Primero debes completar la actual para desbloquear la siguiente.</p>
            </div>
        </div>
    </div>
</div>
@endsection
