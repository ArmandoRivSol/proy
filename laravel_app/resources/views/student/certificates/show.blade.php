@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow rounded-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h1 class="h3 mb-1">Reconocimiento final</h1>
                        <p class="text-secondary mb-0">Puedes descargarlo en SVG o imprimir esta pantalla como PDF.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('student.certificates.download', $course) }}" class="btn btn-success">Descargar SVG</a>
                        <button onclick="window.print()" class="btn btn-outline-secondary">Guardar como PDF</button>
                    </div>
                </div>
                <div class="certificate-frame p-4 bg-white rounded-4 border text-center">
                    <h2 class="display-6 fw-bold gradient-text">EduNova</h2>
                    <p class="text-uppercase text-secondary small mb-4">Reconocimiento oficial de finalización</p>
                    <p>Se reconoce a</p>
                    <h3 class="display-6 fw-bold mb-3">{{ auth()->user()->name }}</h3>
                    <p>por concluir satisfactoriamente el curso</p>
                    <h4 class="h2 fw-bold mb-3">{{ $course->title }}</h4>
                    <p class="text-secondary mb-4">Código: {{ $certificate->code }}</p>
                    <div class="d-flex justify-content-center gap-5 small text-secondary">
                        <div>Emitido<br><strong>{{ optional($certificate->issued_at)->format('d/m/Y') }}</strong></div>
                        <div>Plataforma<br><strong>EduNova</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
