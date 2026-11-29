@extends('adminlte::page')

@section('title', 'Editar Plato')

@section('content_header')
@stop

@section('content')
<section class="section py-4">

    <!-- Header de la Sección -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0" style="letter-spacing: -0.5px;">Gestión de Platos</h3>
            <p class="text-muted small m-0">Modifica los datos y la categoría del plato seleccionado</p>
        </div>
        <div>
            <a href="{{ route('platos.index') }}" class="btn btn-outline-secondary px-3 py-2 rounded-3 shadow-sm fw-semibold d-inline-flex align-items-center gap-2">
                <i class="fa fa-arrow-left"></i> <span>Volver</span>
            </a>
        </div>
    </div>

    <div class="section-body">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <!-- Tarjeta Principal del Formulario -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    <!-- Cabecera de la Tarjeta -->
                    <div class="card-header text-white px-4 py-3" style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);">
                        <h5 class="modal-title fw-bold d-flex align-items-center gap-2 m-0 text-white">
                            <i class="fa fa-edit"></i> Editar Información del Plato
                        </h5>
                    </div>

                    <div class="card-body p-4 bg-light">

                        <div class="bg-white p-4 rounded-4 shadow-sm border border-secondary border-opacity-10">

                            <!-- Logotipo Oficial / Identidad Visual -->
                            <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-10">
                                <div class="px-3 py-2 d-inline-block bg-white rounded-3 shadow-sm border border-secondary border-opacity-10">
                                    <img src="{{ asset('vendor/adminlte/dist/img/restaurant-venjav-logo.png') }}"
                                         alt="Restaurant Management System by VENJAV TECH"
                                         style="max-width: 200px; width: 100%; height: auto; object-fit: contain;"
                                         onerror="this.src='{{ asset('vendor/adminlte/dist/img/mesa-restaurante.png') }}'">
                                </div>
                            </div>

                            <form action="{{ route('platos.update', $plato->IdPlato) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                @csrf
                                @method('PUT')

                                <div class="row g-3">

                                    <!-- Nombre del Plato -->
                                    <div class="col-12">
                                        <label for="NombrePlato" class="form-label fw-semibold text-dark small mb-1">Nombre del Plato <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-signature"></i></span>
                                            <input type="text"
                                                   class="form-control border-start-0 ps-0 shadow-none bg-light"
                                                   name="NombrePlato"
                                                   id="NombrePlato"
                                                   value="{{ $plato->NombrePlato }}"
                                                   placeholder="Escribir Nombre del Plato..."
                                                   required
                                                   autocomplete="off">
                                        </div>
                                    </div>

                                    <!-- Precio del Plato -->
                                    <div class="col-md-6">
                                        <label for="PrecioPlato" class="form-label fw-semibold text-dark small mb-1">Precio Unitario (S/.) <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted px-3">S/.</span>
                                            <input type="number"
                                                   step="0.01"
                                                   min="0.01"
                                                   class="form-control border-start-0 ps-0 shadow-none bg-light"
                                                   name="PrecioPlato"
                                                   id="PrecioPlato"
                                                   value="{{ $plato->PrecioPlato }}"
                                                   placeholder="0.00"
                                                   required>
                                        </div>
                                    </div>

                                    <!-- Categoría del Plato -->
                                    <div class="col-md-6">
                                        <label for="IdCategoriaPlatos" class="form-label fw-semibold text-dark small mb-1">Categoría del Plato <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-list"></i></span>
                                            <select class="form-select border-start-0 ps-0 shadow-none bg-light"
                                                    name="IdCategoriaPlatos"
                                                    id="IdCategoriaPlatos"
                                                    required>
                                                @foreach ($cat_plato as $cp)
                                                    <option value="{{ $cp->IdCategoriaPlatos }}" {{ $plato->IdCategoriaPlatos == $cp->IdCategoriaPlatos ? 'selected' : '' }}>
                                                        {{ $cp->NombreCategoriaPlato }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    @include('platos.partials.campos-extra', ['plato' => $plato])
                                </div>

                                @if ($errors->any())
                                    <div class="alert alert-danger mt-3 mb-0 small">{{ $errors->first() }}</div>
                                @endif

                                <!-- Botones de Guardar / Cancelar -->
                                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top border-secondary border-opacity-10">
                                    <a href="{{ route('platos.index') }}" class="btn btn-light px-4 py-2 rounded-3 text-secondary fw-semibold border">
                                        Cancelar
                                    </a>
                                    <button type="submit" class="btn text-white px-4 py-2 rounded-3 shadow-sm fw-semibold" id="btnGuardar" style="background-color: #EA580C; border-color: #EA580C;">
                                        <i class="fa fa-save me-1"></i> Actualizar Plato
                                    </button>
                                </div>

                            </form>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@stop

@section('css')
<style>
    .form-control:focus, .form-select:focus {
        border-color: #EA580C !important;
        box-shadow: 0 0 0 0.2rem rgba(234, 88, 12, 0.15) !important;
        background-color: #ffffff !important;
    }
    .input-group:focus-within .input-group-text {
        border-color: #EA580C !important;
        color: #EA580C !important;
    }
    #btnGuardar:hover {
        background-color: #C2410C !important;
        border-color: #C2410C !important;
    }
</style>
@stop

@section('js')
@stop
