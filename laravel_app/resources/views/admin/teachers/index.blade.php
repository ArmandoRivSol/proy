@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Profesores</h1>
    <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">Agregar profesor</a>
</div>
<div class="card border-0 shadow rounded-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Nombre</th><th>Correo</th><th>Especialidad</th></tr></thead>
                <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td>{{ $teacher->name }}</td>
                            <td>{{ $teacher->email }}</td>
                            <td>{{ $teacher->specialty }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No hay profesores registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
