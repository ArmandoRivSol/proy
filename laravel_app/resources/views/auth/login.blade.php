@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card border-0 shadow rounded-4">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Iniciar sesión</h1>
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Recordarme</label>
                    </div>
                    <button class="btn btn-primary w-100">Entrar</button>
                </form>
                <div class="mt-3 d-flex justify-content-between small">
                    <a href="{{ route('password.request') }}">Olvidé mi contraseña</a>
                    <a href="{{ route('register') }}">Crear cuenta</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
