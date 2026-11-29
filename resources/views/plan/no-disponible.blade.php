@extends('adminlte::page')

@section('title', 'Módulo no disponible')

@section('content_header')
@stop

@section('content')
    <div class="row justify-content-center py-5">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center p-5">
                    <i class="fas fa-lock fa-3x text-warning mb-3"></i>
                    <h3 class="font-weight-bold">Módulo no incluido en tu plan</h3>
                    <p class="text-muted mb-4">
                        Tu plan actual es <strong>{{ \App\Support\Plan::nombre() }}</strong>.
                        Para usar este módulo, mejora tu plan.
                    </p>
                    @if (config('planes.contacto.whatsapp'))
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', config('planes.contacto.whatsapp')) }}?text={{ urlencode('Hola, quiero mejorar mi plan del sistema de restaurante.') }}"
                           target="_blank" rel="noopener" class="btn btn-success">
                            <i class="fab fa-whatsapp"></i> Solicitar mejora de plan
                        </a>
                    @endif
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary ml-2">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
