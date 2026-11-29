@extends('adminlte::page')

@section('title', 'Detalle de Ingreso')

@section('content_header')
@stop

@section('content')
    <section class="section py-4">
        <!-- Header de la Sección con Título y Navegación -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold text-dark m-0" style="letter-spacing: -0.5px;">Detalle de Ingreso al Inventario</h3>
                <p class="text-muted small m-0">Consulta los productos, cantidades y costos registrados en esta operación</p>
            </div>

            <div>
                <a href="{{ route('ingresos.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 shadow-sm fw-semibold">
                    <i class="fa fa-arrow-left"></i> <span>Volver al listado</span>
                </a>
            </div>
        </div>

        <div class="section-body">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 bg-white">

                    <!-- Identidad del Sistema (Logo Horizontal Legible) -->
                    <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-10">
                        <div class="px-3 py-2 d-inline-block bg-white rounded-3 shadow-sm border border-secondary border-opacity-10">
                            <img src="{{ asset('vendor/adminlte/dist/img/restaurant-venjav-logo.png') }}" alt="Restaurant Management System by VENJAV TECH" style="max-width: 210px; width: 100%; height: auto; object-fit: contain;">
                        </div>
                    </div>

                    <!-- Tarjeta / Insignia de Fecha de Ingreso -->
                    <div class="d-flex align-items-center justify-content-between bg-light p-3 rounded-3 border border-secondary border-opacity-10 mb-4">
                        <div class="d-flex align-items-center gap-2 text-secondary fw-semibold">
                            <i class="fa fa-calendar-alt text-primary fs-5" style="color: #EA580C !important;"></i>
                            <span>Fecha de Operación:</span>
                        </div>
                        <div>
                            @foreach ($detalle_i as $item)
                                <span class="badge bg-white text-dark border px-3 py-2 fs-6 shadow-sm fw-bold">
                                    {{ date('d/m/Y', strtotime($item->created_at)) }}
                                </span>
                                @break
                            @endforeach
                        </div>
                    </div>

                    <!-- Tabla de Detalles Moderna -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tblDetalleIngreso">
                            <thead class="text-uppercase text-white" style="background-color: #EA580C; font-size: 0.75rem; letter-spacing: 0.5px;">
                                <tr>
                                    <th class="py-3 px-3">Producto</th>
                                    <th class="py-3 px-3">Cantidad</th>
                                    <th class="py-3 px-3">Costo Unitario</th>
                                    <th class="py-3 px-3 text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detalle_i as $item)
                                    <tr class="border-bottom border-light">
                                        <td style="display: none;">{{ $item->IdDetalleIngreso }}</td>
                                        <td style="display: none;">{{ $item->IdIngreso }}</td>

                                        <td class="py-3 px-3 fw-semibold text-dark">{{ $item->NombreProducto }}</td>
                                        <td class="py-3 px-3">
                                            <span class="badge bg-light text-dark border px-2 py-1 fw-bold">
                                                {{ $item->Cantidad }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-secondary">S/. {{ number_format($item->CostoUnitario, 2) }}</td>
                                        <td class="py-3 px-3 text-end fw-bold text-success">S/. {{ number_format($item->CostoTotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="border-top border-secondary border-opacity-25 bg-light">
                                    <th colspan="3" class="text-end py-3 text-dark fw-bold">TOTAL A PAGAR:</th>
                                    <th class="text-end py-3 text-success fw-bold fs-5">
                                        S/. {{ number_format($total, 2) }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </section>
@stop

@section('css')
    <style>
        .table > :not(caption) > * > * {
            padding: 0.85rem 0.5rem;
        }
    </style>
@stop

@section('js')
@stop
