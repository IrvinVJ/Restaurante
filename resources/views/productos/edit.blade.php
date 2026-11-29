@extends('adminlte::page')

@section('title', 'Editar Producto')

@section('content_header')
@stop

@section('content')
    <section class="section py-4">
        <!-- Header de la Sección con Navegación -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold text-dark m-0" style="letter-spacing: -0.5px;">Editar Producto</h3>
                <p class="text-muted small m-0">Actualiza la información, existencias o precio del ítem seleccionado</p>
            </div>

            <div>
                <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 shadow-sm fw-semibold">
                    <i class="fa fa-arrow-left"></i> <span>Volver al listado</span>
                </a>
            </div>
        </div>

        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">

                    <!-- Tarjeta Principal de Edición -->
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                        <!-- Header de la Tarjeta con Gradiente Anaranjado -->
                        <div class="card-header px-4 py-3 border-bottom-0 text-white" style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle p-2 bg-white bg-opacity-10 text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fa fa-edit fs-5"></i>
                                </div>
                                <div>
                                    <h5 class="modal-title text-white fw-bold m-0">Modificar Datos del Producto</h5>
                                    <span class="text-white text-opacity-75 small">ID Producto: #{{ $producto->IdProducto }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4 bg-light">
                            <!-- Formulario Principal -->
                            <form action="{{ route('productos.update', $producto->IdProducto) }}" method="POST" class="needs-validation" novalidate>
                                @csrf
                                {{ method_field('PUT') }}

                                <!-- Panel Interior Blanco con Sombra Sutil -->
                                <div class="bg-white p-4 rounded-4 shadow-sm border border-secondary border-opacity-10">

                                    <!-- Identidad del Sistema (Logo Horizontal Legible) -->
                                    <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-10">
                                        <div class="px-3 py-2 d-inline-block bg-white rounded-3 shadow-sm border border-secondary border-opacity-10">
                                            <img src="{{ asset('vendor/adminlte/dist/img/restaurant-venjav-logo.png') }}" alt="Restaurant Management System by VENJAV TECH" style="max-width: 220px; width: 100%; height: auto; object-fit: contain;">
                                        </div>
                                    </div>

                                    <div class="row g-3">

                                        <!-- Nombre del Producto -->
                                        <div class="col-12">
                                            <label for="NombreProducto" class="form-label fw-semibold text-dark small mb-1">Nombre del Producto <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-tag"></i></span>
                                                <input type="text" class="form-control border-start-0 ps-0 shadow-none bg-light" name="NombreProducto" id="NombreProducto" value="{{ $producto->NombreProducto }}" placeholder="Escribir Nombre del producto..." required autocomplete="off">
                                            </div>
                                            <div class="invalid-feedback">Por favor ingrese el nombre del producto.</div>
                                        </div>

                                        <!-- Stock / Cantidad -->
                                        <div class="col-md-6">
                                            <label for="Stock" class="form-label fw-semibold text-dark small mb-1">Cantidad / Stock <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-cubes"></i></span>
                                                <input type="number" min="0" step="1" class="form-control border-start-0 ps-0 shadow-none bg-light" name="Stock" id="Stock" value="{{ $producto->Stock }}" placeholder="Escribe el N° de productos..." required>
                                            </div>
                                            <div class="invalid-feedback">Ingrese una cantidad válida.</div>
                                        </div>

                                        <!-- Unidad de Medida -->
                                        <div class="col-md-6">
                                            <label for="IdUnidadMedida" class="form-label fw-semibold text-dark small mb-1">Unidad de Medida <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-balance-scale"></i></span>
                                                <select class="form-select border-start-0 ps-0 shadow-none bg-light" name="IdUnidadMedida" id="IdUnidadMedida" required>
                                                    <option disabled value="">-----ELIJA LA UNIDAD DE MEDIDA-----</option>
                                                    @foreach ($um as $u)
                                                        <option value="{{ $u->IdUnidadMedida }}" {{ $producto->IdUnidadMedida == $u->IdUnidadMedida ? 'selected' : '' }}>
                                                            {{ $u->DescripcionUM }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="invalid-feedback">Seleccione una unidad de medida.</div>
                                        </div>

                                        <!-- Precio del Producto -->
                                        <div class="col-12">
                                            <label for="PrecioProducto" class="form-label fw-semibold text-dark small mb-1">Precio del Producto (S/.) <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-dollar-sign"></i></span>
                                                <input type="number" min="0" step="0.01" class="form-control border-start-0 ps-0 shadow-none bg-light" name="PrecioProducto" id="PrecioProducto" value="{{ $producto->PrecioProducto }}" placeholder="Escribe el precio del producto..." required>
                                            </div>
                                            <div class="invalid-feedback">Ingrese un precio válido.</div>
                                        </div>

                                    </div>

                                </div>

                                <!-- Footer de Acciones del Formulario -->
                                <div class="d-flex justify-content-end align-items-center gap-2 mt-4 pt-2">
                                    <a href="{{ route('productos.index') }}" class="btn btn-light px-4 py-2 rounded-3 text-secondary fw-semibold border">
                                        Cancelar
                                    </a>
                                    <button type="submit" class="btn text-white px-4 py-2 rounded-3 fw-semibold shadow-sm transition-all" name="btnGuardar" id="btnGuardar" style="background-color: #EA580C; border-color: #EA580C;">
                                        <i class="fa fa-save me-1"></i> Guardar Cambios
                                    </button>
                                </div>

                            </form>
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
            background-color: #ffffff !important;
            border-color: #EA580C !important;
            box-shadow: 0 0 0 0.25rem rgba(234, 88, 12, 0.15) !important;
        }
    </style>
@stop

@section('js')
    <!-- Cargar SweetAlert2 desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('datos'))
        <script>
            Swal.fire({
                title: '¡Éxito!',
                text: '{{ session('datos') }}',
                icon: 'success',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#EA580C',
                borderRadius: '1rem'
            });
        </script>
    @endif
@stop
