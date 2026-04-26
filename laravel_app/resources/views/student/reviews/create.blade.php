@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow rounded-4">
            <div class="card-body p-4">
                <h1 class="h3 mb-3">Califica el curso</h1>
                <p class="text-secondary">Para cerrar tu experiencia en la plataforma, la calificación y el comentario son obligatorios.</p>
                <form method="POST" action="{{ route('student.reviews.store', $course) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Puntuación</label>
                        <select name="rating" class="form-select" required>
                            <option value="">Selecciona</option>
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}">{{ $i }} estrella{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Comentario</label>
                        <textarea name="comment" class="form-control" rows="5" required></textarea>
                    </div>
                    <button class="btn btn-primary w-100">Guardar reseña</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
