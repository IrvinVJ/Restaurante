@extends('adminlte::page')

@section('title', 'Ingresos')

@section('content_header')
@stop

@section('content')
    <section class="section py-4">

        <!-- Header de la vista de Ingresos e Inventario -->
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
                            Gestión de Ingresos e Inventario
                        </h3>

                        <p class="dashboard-description mb-0">
                            Administra las compras y entradas de productos al almacén corporativo.
                        </p>

                    </div>

                </div>

                <!-- Acciones Principales -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3 mt-md-0">

                    @can('crear-ingreso')
                        <button
                            class="btn text-white px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 fw-semibold"
                            data-toggle="modal" data-target="#CrearIngreso"
                            style="background-color: #EA580C; border-color: #EA580C;">

                            <i class="fa fa-plus"></i>
                            <span>Nuevo Ingreso</span>

                        </button>
                    @endcan

                    @can('ver-reporte')
                        <a class="btn btn-outline-danger px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 fw-semibold"
                            href="{{ route('ingresos.pdf') }}" target="_blank">

                            <i class="fa fa-file-pdf"></i>
                            <span>Exportar PDF</span>

                        </a>
                    @endcan

                </div>

            </div>

        </div>


        <div class="section-body">
            <div class="row">
                <div class="col-lg-12">

                    <!-- Tarjeta Principal -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4">

                            <!-- Incluir Modal de Creación -->
                            @include('ingresos.ModalCrear')

                            <!-- Tabla Moderna y Limpia -->
                            <div class="table-responsive rounded-3 border border-secondary border-opacity-10">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="text-uppercase text-white"
                                        style="background-color: #EA580C; font-size: 0.75rem; letter-spacing: 0.5px;">
                                        <tr>
                                            <th style="display: none;">ID</th>
                                            <th class="py-3 px-4">Fecha de Ingreso</th>
                                            <th class="py-3 px-4 text-center">Acciones</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($ingresos as $item)
                                            <tr class="border-bottom border-light">
                                                <td style="display: none;">{{ $item->IdIngreso }}</td>
                                                <td class="py-3 px-4 fw-semibold text-dark">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="fa fa-calendar-alt text-muted"></i>
                                                        <span>{{ date('d-m-Y', strtotime($item->created_at)) }}</span>
                                                    </div>
                                                </td>

                                                <td class="py-3 px-4 text-center">
                                                    <div class="d-inline-flex align-items-center gap-1" role="group">

                                                        <!-- Botón Detalles -->
                                                        <form action="{{ route('ingresos.show', $item->IdIngreso) }}"
                                                            method="GET" class="m-0">
                                                            <button type="submit"
                                                                class="btn btn-sm btn-outline-success px-2 py-1 rounded-2"
                                                                title="Ver Detalles">
                                                                <i class="fa fa-eye"></i> Detalles
                                                            </button>
                                                        </form>

                                                        <!-- Botón Editar -->
                                                        @can('editar-ingreso')
                                                            <a class="btn btn-sm btn-outline-info px-2 py-1 rounded-2"
                                                                href="{{ route('ingresos.edit', $item->IdIngreso) }}"
                                                                title="Editar Registro">
                                                                <i class="fa fa-edit"></i> Editar
                                                            </a>
                                                        @endcan

                                                        <!-- Botón Borrar (Usa la clase formEliminar integrada con myscripts.js) -->
                                                        @can('borrar-ingreso')
                                                            <form class="formEliminar d-inline m-0"
                                                                action="{{ route('ingresos.destroy', $item->IdIngreso) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger px-2 py-1 rounded-2"
                                                                    title="Eliminar Ingreso">
                                                                    <i class="fa fa-trash"></i> Borrar
                                                                </button>
                                                            </form>
                                                        @endcan

                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center py-4 text-muted small">
                                                    No hay registros de ingresos registrados actualmente.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </section>
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/MyStyles.css') }}">
    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(234, 88, 12, 0.03);
        }

        .btn-outline-success:hover {
            background-color: #198754;
            color: #fff !important;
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
    <!-- Cargar SweetAlert2 por CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Cargar scripts personalizados con tu función global de eliminación -->
    <script src="{{ asset('js/myscripts.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Inicializamos la función genérica con la clase de nuestros formularios de eliminación
            inicializarEliminarBoton('.formEliminar');
        });
    </script>
@stop
