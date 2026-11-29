@extends('adminlte::page')

@section('title', 'Editar Ingreso')

@section('content_header')
@stop

@section('content')
    <section class="section py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold text-dark m-0" style="letter-spacing: -0.5px;">Editar Registro de Ingreso
                    #{{ $ingresos->IdIngreso }}</h3>
                <p class="text-muted small m-0">Modifica la fecha o actualiza las cantidades y costos de los productos</p>
            </div>
            <div>
                <a href="{{ route('ingresos.index') }}"
                    class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 shadow-sm fw-semibold">
                    <i class="fa fa-arrow-left"></i> <span>Volver al listado</span>
                </a>
            </div>
        </div>

        <form action="{{ route('ingresos.update', $ingresos->IdIngreso) }}" method="POST">
            @csrf
            {{ method_field('PUT') }}

            <div class="section-body">
                <div class="row g-4">

                    <!-- Columna Izquierda: Tabla con campos editables de Cantidad y Costo -->
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                            <div class="card-header bg-white px-4 py-3 border-bottom border-secondary border-opacity-10">
                                <h6 class="fw-bold text-dark m-0"><i class="fa fa-list-alt me-2"
                                        style="color: #EA580C;"></i> Editar Productos y Costos</h6>
                            </div>
                            <div class="card-body p-4 bg-light">
                                <div
                                    class="table-responsive bg-white rounded-3 border border-secondary border-opacity-10 p-2">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="text-uppercase text-white"
                                            style="background-color: #EA580C; font-size: 0.70rem; letter-spacing: 0.5px;">
                                            <tr>
                                                <th class="py-2 px-3">Producto</th>
                                                <th class="py-2 px-3 text-center" style="width: 25%;">Cantidad</th>
                                                <th class="py-2 px-3" style="width: 25%;">Costo Unit. (S/.)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (isset($detalle_i) && count($detalle_i) > 0)
                                                @foreach ($detalle_i as $item)
                                                    <tr>
                                                        <!-- Campo oculto para identificar el ID del detalle existente -->
                                                        <input type="hidden" name="detalle_id[]"
                                                            value="{{ $item->IdDetalleIngreso }}">
                                                        <input type="hidden" name="producto_id[]"
                                                            value="{{ $item->IdProducto }}">

                                                        <td class="py-2 px-3 fw-semibold text-dark">
                                                            {{ $item->NombreProducto }}</td>
                                                        <td class="py-2 px-3 text-center">
                                                            <input type="number" step="any" min="1"
                                                                class="form-control form-control-sm text-center shadow-none"
                                                                name="cantidad[]" value="{{ $item->Cantidad }}" required>
                                                        </td>
                                                        <td class="py-2 px-3">
                                                            <input type="number" step="0.01" min="0.01"
                                                                class="form-control form-control-sm shadow-none"
                                                                name="costo_unitario[]" value="{{ $item->CostoUnitario }}"
                                                                required>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="3" class="text-center py-4 text-muted small">No hay
                                                        detalles asociados a este ingreso.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Columna Derecha: Datos Generales (Fecha y Guardar) -->
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                            <div class="card-header px-4 py-3 border-bottom-0 text-white"
                                style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle p-2 bg-white bg-opacity-10 text-white d-flex align-items-center justify-content-center"
                                        style="width: 35px; height: 35px;">
                                        <i class="fa fa-edit fs-6"></i>
                                    </div>
                                    <div>
                                        <h6 class="modal-title text-white fw-bold m-0">Datos Generales</h6>
                                        <span class="text-white text-opacity-75" style="font-size: 0.75rem;">Actualizar
                                            fecha de registro</span>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-4 bg-light">
                                <div class="bg-white p-4 rounded-4 shadow-sm border border-secondary border-opacity-10">

                                    <!-- Logo Institucional -->
                                    <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-10">
                                        <div
                                            class="px-3 py-2 d-inline-block bg-white rounded-3 shadow-sm border border-secondary border-opacity-10">
                                            <img src="{{ asset('vendor/adminlte/dist/img/restaurant-venjav-logo.png') }}"
                                                alt="VENJAV TECH"
                                                style="max-width: 180px; width: 100%; height: auto; object-fit: contain;">
                                        </div>
                                    </div>

                                    <!-- Campo Fecha -->
                                    <div class="form-group mb-0">
                                        <label for="created_at" class="form-label fw-semibold text-dark small mb-1">Fecha de
                                            Ingreso <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted px-3"><i
                                                    class="fa fa-calendar-day"></i></span>
                                            <input type="date"
                                                class="form-control border-start-0 ps-0 shadow-none bg-light"
                                                name="created_at" id="created_at"
                                                value="{{ date('Y-m-d', strtotime($ingresos->created_at)) }}" required>
                                        </div>
                                    </div>

                                </div>

                                <!-- Botones de Acción -->
                                <div class="d-flex justify-content-end align-items-center gap-2 mt-4">
                                    <a href="{{ route('ingresos.index') }}"
                                        class="btn btn-light px-3 py-2 rounded-3 text-secondary fw-semibold border small">
                                        Cancelar
                                    </a>
                                    <button type="submit"
                                        class="btn text-white px-4 py-2 rounded-3 fw-semibold shadow-sm transition-all small"
                                        style="background-color: #EA580C; border-color: #EA580C;">
                                        <i class="fa fa-save me-1"></i> Guardar Cambios
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </section>
@stop

@section('css')
    <style>
        .form-control:focus {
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
