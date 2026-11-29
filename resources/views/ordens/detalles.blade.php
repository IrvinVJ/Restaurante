@extends('adminlte::page')

@section('title', 'Detalle de Orden')

@section('content_header')
@stop

@section('content')
    <section class="section py-4">

        <!-- Header de la Sección -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold text-dark m-0" style="letter-spacing: -0.5px;">Detalle de la Orden</h3>
                <p class="text-muted small m-0">Consulta los platillos, cantidades y costos asociados al pedido</p>
            </div>
            <div>
                <a href="{{ route('ordens.index') }}" class="btn btn-outline-secondary px-3 py-2 rounded-3 shadow-sm fw-semibold d-inline-flex align-items-center gap-2">
                    <i class="fa fa-arrow-left"></i> <span>Volver a Órdenes</span>
                </a>
            </div>
        </div>

        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <!-- Tarjeta Contenedora Principal -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                        <!-- Cabecera de la Tarjeta con Gradiente Anaranjado -->
                        <div class="card-header text-white px-4 py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);">
                            <h5 class="modal-title fw-bold d-flex align-items-center gap-2 m-0 text-white">
                                <i class="fa fa-receipt"></i> Resumen de Pedido
                            </h5>
                            <div>
                                @foreach ($detalle_o as $item)
                                    <span class="badge bg-white text-dark px-3 py-2 rounded-pill fw-bold shadow-sm" style="color: #EA580C !important;">
                                        <i class="fa fa-utensils me-1"></i> Mesa N°: {{ $item->IdMesa }}
                                    </span>
                                    @break
                                @endforeach
                            </div>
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

                                <!-- Tabla de Detalles -->
                                <div class="table-responsive rounded-3 border border-secondary border-opacity-10">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="text-uppercase text-white" style="background-color: #EA580C; font-size: 0.75rem; letter-spacing: 0.5px;">
                                            <tr>
                                                <th class="py-3 px-4">Plato</th>
                                                <th class="py-3 px-4 text-center">Cantidad</th>
                                                <th class="py-3 px-4 text-right">Costo Unitario</th>
                                                <th class="py-3 px-4 text-right">Sub Total</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse ($detalle_o as $item)
                                                <tr class="border-bottom border-light">
                                                    <td class="py-3 px-4 fw-semibold text-dark">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <i class="fa fa-concierge-bell text-muted small"></i>
                                                            <span>{{ $item->NombrePlato }}</span>
                                                        </div>
                                                    </td>
                                                    <td class="py-3 px-4 text-center">
                                                        <span class="badge bg-light text-dark border px-2 py-1 fw-bold">
                                                            {{ $item->Cantidad }} unids.
                                                        </span>
                                                    </td>
                                                    <td class="py-3 px-4 text-right text-muted">
                                                        S/. {{ number_format($item->PrecioPlato, 2) }}
                                                    </td>
                                                    <td class="py-3 px-4 text-right fw-bold text-dark">
                                                        S/. {{ number_format($item->CostoTotal, 2) }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-4 text-muted">
                                                        No se encontraron detalles registrados para esta orden.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>

                                        <tfoot>
                                            <tr style="background-color: #FFF7ED;">
                                                <th colspan="3" class="text-right py-3 px-4 fw-bold text-dark" style="font-size: 0.95rem;">
                                                    TOTAL A PAGAR:
                                                </th>
                                                <th class="text-right py-3 px-4" style="font-size: 1.15rem; color: #EA580C;">
                                                    <span id="total_pagar_html">S/. {{ number_format($total, 2) }}</span>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </section>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(234, 88, 12, 0.03);
        }
    </style>
@stop

@section('js')
    <script>
        console.log('Detalle de orden cargado correctamente.');
    </script>
@stop

