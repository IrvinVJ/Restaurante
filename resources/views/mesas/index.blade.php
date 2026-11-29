@extends('adminlte::page')

@section('title', 'Mesas')

@section('content_header')
@stop

@section('content')
    <section class="section py-4">

        <!-- Header de la vista de Mesas -->
        <div class="dashboard-header mb-4 p-3 p-md-4 rounded-lg shadow-sm">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">

                <!-- Logo e Información -->
                <div class="d-flex flex-column flex-md-row align-items-center">

                    <!-- Logo -->
                    <div class="dashboard-logo mb-3 mb-md-0 mr-md-4">
                        <img src="{{ asset('vendor/adminlte/dist/img/logo-venjavtech.svg') }}" alt="Logo VENJAV TECH"
                            class="img-fluid">
                    </div>

                    <!-- Información -->
                    <div class="text-center text-md-left">

                        <span class="dashboard-label">
                            PLATAFORMA DE GESTIÓN EMPRESARIAL
                        </span>

                        <h3 class="dashboard-title mb-1">
                            Gestión de Mesas del Salón
                        </h3>

                        <p class="dashboard-description mb-0">
                            Administra la distribución, disponibilidad y estado en tiempo real de las mesas.
                        </p>

                    </div>

                </div>

                <!-- Acciones Principales -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3 mt-md-0">

                    @can('crear-mesa')
                        <button
                            class="btn text-white px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 fw-semibold"
                            data-toggle="modal" data-target="#CrearMesa"
                            style="background-color: #EA580C; border-color: #EA580C;">

                            <i class="fa fa-plus"></i>
                            <span>Nueva Mesa</span>

                        </button>
                    @endcan

                </div>

            </div>

        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-lg-12">

                    <!-- Tarjeta Contenedora Principal -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4">

                            <!-- Barra de Resumen Rápido de Estados -->
                            <div
                                class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom">
                                <span class="text-muted small fw-semibold">
                                    Total registradas: <strong class="text-dark">{{ count($mesas) }} mesas</strong>
                                </span>
                                <div class="d-flex flex-wrap align-items-center gap-3 small">
                                    <span class="d-inline-flex align-items-center gap-1 text-success fw-semibold">
                                        <i class="fa fa-circle" style="font-size: 8px;"></i>
                                        Disponibles: {{ $mesas->where('IdEstadoMesas', 1)->count() }}
                                    </span>
                                    <span class="d-inline-flex align-items-center gap-1 text-warning fw-semibold">
                                        <i class="fa fa-circle" style="font-size: 8px;"></i>
                                        Ocupadas / Reservadas: {{ $mesas->whereIn('IdEstadoMesas', [2, 3])->count() }}
                                    </span>
                                </div>
                            </div>

                            <!-- Modal de Creación -->
                            @include('mesas.ModalCrear')

                            <!-- Grid Responsivo de Mesas -->
                            <div class="mesas-grid">
                                @forelse ($mesas as $item)
                                    @php
                                        $esDisponible = $item->IdEstadoMesas == 1;
                                        $esOcupada = in_array($item->IdEstadoMesas, [2, 3]);
                                    @endphp

                                    <div
                                        class="mesa-card rounded-4 p-3 text-center d-flex flex-column justify-content-between {{ $esDisponible ? 'mesa-disponible' : ($esOcupada ? 'mesa-ocupada' : 'mesa-neutro') }}">

                                        <!-- Indicador Superior de Estado -->
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted fw-bold"
                                                style="font-size: 0.72rem; letter-spacing: 0.5px;">
                                                #{{ str_pad($item->IdMesa, 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            @if ($esDisponible)
                                                <span class="badge-estado estado-disponible">
                                                    <i class="fa fa-check-circle me-1"></i>
                                                    {{ $item->DescripcionEstadoMesas }}
                                                </span>
                                            @elseif ($esOcupada)
                                                <span class="badge-estado estado-ocupada">
                                                    <i class="fa fa-clock me-1"></i> {{ $item->DescripcionEstadoMesas }}
                                                </span>
                                            @else
                                                <span class="badge-estado estado-neutro">
                                                    {{ $item->DescripcionEstadoMesas }}
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Imagen y Nombre de la Mesa -->
                                        <div class="my-2">
                                            <div class="mesa-img-wrapper mx-auto mb-2">
                                                <img src="{{ asset('vendor/adminlte/dist/img/mesa-restaurante.png') }}"
                                                    class="img-fluid mesa-img" alt="Mesa {{ $item->IdMesa }}">
                                            </div>
                                            <h5 class="fw-bold text-dark mb-0">Mesa {{ $item->IdMesa }}</h5>
                                        </div>

                                        <!-- Botones de Acción -->
                                        <div
                                            class="d-flex justify-content-center align-items-center gap-2 pt-3 mt-2 border-top border-light">
                                            @can('editar-mesa')
                                                <a class="btn btn-sm btn-outline-info px-3 py-1 rounded-2 fw-semibold"
                                                    href="{{ route('mesas.edit', $item->IdMesa) }}" title="Editar Mesa">
                                                    <i class="fa fa-edit"></i> Editar
                                                </a>
                                            @endcan

                                            @if (\App\Support\Plan::tiene('pedidos_qr'))
                                                <a class="btn btn-sm btn-outline-dark px-3 py-1 rounded-2 fw-semibold"
                                                    href="{{ route('mesas.qr', ['mesa' => $item->IdMesa]) }}" title="QR de la mesa">
                                                    <i class="fas fa-qrcode"></i> QR
                                                </a>
                                            @endif

                                            @can('borrar-mesa')
                                                <form action="{{ route('mesas.destroy', $item->IdMesa) }}" method="POST"
                                                    class="d-inline m-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-sm btn-outline-danger px-3 py-1 rounded-2 fw-semibold btnEliminar"
                                                        title="Eliminar Mesa">
                                                        <i class="fa fa-trash"></i> Borrar
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>

                                    </div>
                                @empty
                                    <div class="col-12 text-center py-5 text-muted">
                                        <i class="fa fa-utensils fa-2x mb-2 opacity-50"></i>
                                        <p class="mb-0 small">No hay mesas registradas actualmente en el sistema.</p>
                                    </div>
                                @endforelse
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@stop

@section('css')
    <link rel="stylesheet" href="/css/mystyles.css">
    <style>
        .mesas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1.25rem;
        }

        .mesa-card {
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-top-width: 4px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .mesa-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08);
        }

        .mesa-disponible {
            border-top-color: #16A34A;
        }

        .mesa-ocupada {
            border-top-color: #EA580C;
        }

        .mesa-neutro {
            border-top-color: #64748B;
        }

        .mesa-img-wrapper {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background-color: #FFF7ED;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
        }

        .mesa-img {
            max-height: 56px;
            object-fit: contain;
        }

        .badge-estado {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .estado-disponible {
            background-color: #DCFCE7;
            color: #15803D;
        }

        .estado-ocupada {
            background-color: #FFEDD5;
            color: #C2410C;
        }

        .estado-neutro {
            background-color: #F1F5F9;
            color: #475569;
        }

        .btn-outline-info:hover {
            background-color: #0dcaf0;
            color: #000 !important;
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: #fff !important;
        }
    </style>
@stop

@section('js')
    <!-- Cargar SweetAlert2 desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Cargar scripts globales -->
    <script src="{{ asset('js/myscripts.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Reutilizamos tu función global en myscripts.js
            inicializarEliminarBoton('.btnEliminar');
        });
    </script>

    @if (session('success'))
        <script>
            Swal.fire({
                title: '¡Éxito!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#EA580C'
            });
        </script>
    @endif

    @if (session('datos'))
        <script>
            Swal.fire({
                title: '¡Éxito!',
                text: '{{ session('datos') }}',
                icon: 'success',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#EA580C'
            });
        </script>
    @endif
@stop
