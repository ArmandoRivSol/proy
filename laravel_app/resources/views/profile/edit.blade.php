@extends('layouts.app')
@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow rounded-4">
            <div class="card-body p-4">
                <h2 class="h4 mb-4">Configuración del perfil</h2>
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Correo</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tema</label>
                            <select name="theme" class="form-select">
                                <option value="light" @selected(auth()->user()->theme === 'light')>Claro</option>
                                <option value="dark" @selected(auth()->user()->theme === 'dark')>Oscuro</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Imagen</label>
                            <input type="file" name="avatar" class="form-control">
                        </div>
                    </div>
                    <button class="btn btn-primary mt-4">Guardar cambios</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow rounded-4">
            <div class="card-body p-4">
                <h2 class="h4 mb-4">Cambiar contraseña</h2>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Contraseña actual</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nueva contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmar nueva contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-dark w-100">Actualizar contraseña</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
