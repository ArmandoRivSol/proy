@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Gestión de cursos</h1>
        <p class="text-secondary mb-0">Crea cursos, agrega secciones y sube lecciones para tus alumnos.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-4">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger rounded-4">
        <strong>Revisa los siguientes errores:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow rounded-4 mb-4">
    <div class="card-body p-4">
        <h2 class="h4 mb-3">Crear nuevo curso</h2>

        <form method="POST" action="{{ route('teacher.courses.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre del curso</label>
                <input 
                    type="text" 
                    name="title" 
                    class="form-control" 
                    value="{{ old('title') }}" 
                    placeholder="Ejemplo: Android Studio desde cero"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea 
                    name="description" 
                    class="form-control" 
                    rows="4" 
                    placeholder="Describe qué aprenderá el alumno en este curso"
                    required
                >{{ old('description') }}</textarea>
            </div>

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Portada del curso</label>
                    <input 
                        type="file" 
                        name="thumbnail" 
                        class="form-control" 
                        accept="image/png,image/jpeg,image/jpg,image/webp"
                    >
                    <small class="text-secondary">Formatos permitidos: JPG, PNG, WEBP. Máximo 5 MB.</small>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input type="hidden" name="is_published" value="0">
                        <input 
                            type="checkbox" 
                            class="form-check-input" 
                            name="is_published" 
                            id="is_published" 
                            value="1" 
                            @checked(old('is_published', true))
                        >
                        <label class="form-check-label" for="is_published">
                            Publicar de inmediato
                        </label>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary w-100 mt-4">
                Crear curso
            </button>
        </form>
    </div>
</div>

@forelse($courses as $course)
    <div class="card border-0 shadow rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                <div>
                    <h2 class="h4 mb-1">{{ $course->title }}</h2>
                    <p class="text-secondary mb-2">{{ $course->description }}</p>

                    @if($course->is_published)
                        <span class="badge text-bg-success">Publicado</span>
                    @else
                        <span class="badge text-bg-secondary">No publicado</span>
                    @endif
                </div>

                <span class="badge text-bg-primary">
                    {{ $course->sections->count() }} secciones
                </span>
            </div>

            @if($course->thumbnail)
                <div class="mb-3">
                    <img 
                        src="{{ asset('storage/' . $course->thumbnail) }}" 
                        alt="Portada del curso" 
                        class="img-fluid rounded-4"
                        style="max-height: 220px; object-fit: cover; width: 100%;"
                    >
                </div>
            @endif

            <form method="POST" action="{{ route('teacher.sections.store', $course) }}" class="row g-2 mb-4">
                @csrf

                <div class="col-md-9">
                    <input 
                        type="text" 
                        name="title" 
                        class="form-control" 
                        placeholder="Nueva sección"
                        required
                    >
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary w-100">
                        Agregar sección
                    </button>
                </div>
            </form>

            @forelse($course->sections as $section)
                <div class="border rounded-4 p-3 mb-3 bg-body-tertiary">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h5 mb-0">
                            {{ $section->sort_order }}. {{ $section->title }}
                        </h3>

                        <span class="small text-secondary">
                            {{ $section->lessons->count() }} lecciones
                        </span>
                    </div>

                    <ul class="list-group list-group-flush mb-3">
                        @forelse($section->lessons as $lesson)
                            <li class="list-group-item px-0 bg-transparent">
                                <strong>{{ $lesson->sort_order }}.</strong>
                                {{ $lesson->title }}

                                @if($lesson->video_url)
                                    <br>
                                    <small class="text-secondary">
                                        {{ $lesson->video_url }}
                                    </small>
                                @endif
                            </li>
                        @empty
                            <li class="list-group-item px-0 bg-transparent">
                                Aún no hay lecciones.
                            </li>
                        @endforelse
                    </ul>

                    <form method="POST" action="{{ route('teacher.lessons.store', $section) }}" class="row g-2">
                        @csrf

                        <div class="col-md-3">
                            <input 
                                type="text" 
                                name="title" 
                                class="form-control" 
                                placeholder="Título de la lección"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <input 
                                type="url" 
                                name="video_url" 
                                class="form-control" 
                                placeholder="URL del video"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <input 
                                type="text" 
                                name="content" 
                                class="form-control" 
                                placeholder="Descripción breve"
                            >
                        </div>

                        <div class="col-md-1">
                            <button class="btn btn-dark w-100">
                                +
                            </button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="alert alert-info rounded-4">
                    Este curso aún no tiene secciones. Agrega una para comenzar.
                </div>
            @endforelse
        </div>
    </div>
@empty
    <div class="alert alert-info rounded-4">
        Aún no tienes cursos creados.
    </div>
@endforelse
@endsection