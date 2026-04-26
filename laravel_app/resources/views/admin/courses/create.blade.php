@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow rounded-4">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Alta de curso</h1>
                <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="is_published" value="0">
                    <div class="mb-3">
                        <label class="form-label">Nombre del curso</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Profesor</label>
                        <select name="teacher_id" class="form-select" required>
                            <option value="">Selecciona un profesor</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" @selected((string) old('teacher_id') === (string) $teacher->id)>{{ $teacher->name }} - {{ $teacher->specialty }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Imagen</label>
                            <input type="file" name="thumbnail" class="form-control">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="is_published" id="is_published" value="1" @checked(old('is_published', '1') == '1')>
                                <label class="form-check-label" for="is_published">Publicar de inmediato</label>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 mt-4">Crear curso</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
