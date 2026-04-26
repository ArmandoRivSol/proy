@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Cursos</h1>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">Agregar curso</a>
</div>
<div class="card border-0 shadow rounded-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Curso</th><th>Profesor</th><th>Estado</th></tr></thead>
                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->title }}</td>
                            <td>{{ $course->teacher->name }}</td>
                            <td>{!! $course->is_published ? '<span class="badge text-bg-success">Publicado</span>' : '<span class="badge text-bg-secondary">Borrador</span>' !!}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No hay cursos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
