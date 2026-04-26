@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card border-0 shadow rounded-4">
            <div class="card-body p-4">
                <h1 class="h3 mb-3">Recuperar contraseña</h1>
                <p class="text-secondary">Te enviaremos un enlace para restablecer tu contraseña.</p>
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Enviar enlace</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
