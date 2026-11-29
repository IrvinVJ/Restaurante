@extends('adminlte::page')

@section('title', 'Órdenes y Pedidos')

@section('plugins.Datatables', true)

@section('content_header')
@stop

@section('content')
    <section class="section py-4">

        <!-- Header de la seccion Órdenes y Pedidos -->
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
                            Gestión de Órdenes y Pedidos
                        </h3>

                        <p class="dashboard-description mb-0">
                            Administra las órdenes en curso y consulta el historial de pedidos atendidos.
                        </p>

                    </div>

                </div>

                <!-- Acciones Principales -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3 mt-md-0">

                    @can('crear-pedido')
                        <button
                            class="btn text-white px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 fw-semibold"
                            data-toggle="modal" data-target="#CrearOrden"
                            style="background-color: #EA580C; border-color: #EA580C;">

                            <i class="fa fa-plus"></i>
                            <span>Nueva Orden</span>

                        </button>
                    @endcan

                    @can('ver-reporte')
                        <a class="btn btn-outline-danger px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 fw-semibold"
                            href="{{ route('ordens.pdf') }}" target="_blank">

                            <i class="fa fa-file-pdf"></i>
                            <span>Exportar PDF</span>

                        </a>
                    @endcan

                </div>

            </div>

        </div>

        <div class="section-body">

            <!-- Incluir Modal de Creación -->
            @include('ordens.ModalCrear')

            <!-- SECCIÓN 1: Órdenes en Proceso (Activas) -->
            <div class="row mb-5">
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div
                            class="card-header bg-white px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                                <i class="fa fa-clock text-warning"></i> Órdenes Activas (En Proceso)
                            </h5>
                            <span class="badge px-3 py-1 rounded-pill"
                                style="background-color: #FFEDD5; color: #C2410C; font-weight: 700;">
                                En Atención
                            </span>
                        </div>

                        <div class="card-body p-4">
                            <div class="table-responsive rounded-3 border border-secondary border-opacity-10">
                                <table class="table table-hover align-middle mb-0" id="tblOrdensActivas">
                                    <thead class="text-uppercase text-white"
                                        style="background-color: #EA580C; font-size: 0.75rem; letter-spacing: 0.5px;">
                                        <tr>
                                            <th style="display: none;">ID</th>
                                            <th class="py-3 px-4">Mesa</th>
                                            <th class="py-3 px-4">Estado</th>
                                            <th class="py-3 px-4">Fecha</th>
                                            <th class="py-3 px-4 text-center">Acciones</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($ordens as $item)
                                            @if ($item->IdEstadoOrdens == 1)
                                                <tr class="border-bottom border-light">
                                                    <td style="display: none;">{{ $item->IdOrdens }}</td>
                                                    <td class="py-3 px-4 fw-bold text-dark">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <i class="fa fa-utensils text-muted small"></i>
                                                            <span>Mesa #{{ $item->IdMesa }}</span>
                                                        </div>
                                                    </td>
                                                    <td class="py-3 px-4">
                                                        <span class="badge px-2 py-1 fw-semibold"
                                                            style="background-color: #FFEDD5; color: #C2410C;">
                                                            En Proceso
                                                        </span>
                                                    </td>
                                                    <td class="py-3 px-4 text-muted small">
                                                        {{ date('d-m-Y H:i', strtotime($item->created_at)) }}
                                                    </td>

                                                    <td class="py-3 px-4 text-center">
                                                        <div class="d-inline-flex align-items-center gap-1" role="group">

                                                            <!-- Botón Detalles -->
                                                            <form action="{{ route('ordens.show', $item->IdOrdens) }}"
                                                                method="GET" class="m-0">
                                                                <button type="submit"
                                                                    class="btn btn-sm btn-outline-success px-2 py-1 rounded-2"
                                                                    title="Ver Detalles">
                                                                    <i class="fa fa-eye"></i> Detalles
                                                                </button>
                                                            </form>

                                                            <!-- Botón Editar -->
                                                            @can('editar-pedido')
                                                                <a class="btn btn-sm btn-outline-info px-2 py-1 rounded-2"
                                                                    href="{{ route('ordens.edit', $item->IdOrdens) }}"
                                                                    title="Editar Orden">
                                                                    <i class="fa fa-edit"></i> Editar
                                                                </a>
                                                            @endcan

                                                            <!-- Botón Borrar -->
                                                            @can('borrar-pedido')
                                                                <form action="{{ route('ordens.destroy', $item->IdOrdens) }}"
                                                                    method="POST" class="formEliminar d-inline m-0">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="btn btn-sm btn-outline-danger px-2 py-1 rounded-2 btnEliminar"
                                                                        title="Eliminar Orden">
                                                                        <i class="fa fa-trash"></i> Borrar
                                                                    </button>
                                                                </form>
                                                            @endcan

                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 2: Historial de Pedidos (Atendidas) -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div
                            class="card-header bg-white px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                                <i class="fa fa-history text-success"></i> Historial de Pedidos Atendidos
                            </h5>
                            <span class="badge px-3 py-1 rounded-pill"
                                style="background-color: #DCFCE7; color: #15803D; font-weight: 700;">
                                Completados
                            </span>
                        </div>

                        <div class="card-body p-4">
                            <div class="table-responsive rounded-3 border border-secondary border-opacity-10">
                                <table class="table table-hover align-middle mb-0" id="tblOrdensHistorial">
                                    <thead class="text-uppercase text-white"
                                        style="background-color: #1E293B; font-size: 0.75rem; letter-spacing: 0.5px;">
                                        <tr>
                                            <th style="display: none;">ID</th>
                                            <th class="py-3 px-4">Mesa</th>
                                            <th class="py-3 px-4">Estado</th>
                                            <th class="py-3 px-4">Fecha</th>
                                            <th class="py-3 px-4 text-center">Acciones</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($ordens_atendidas as $o_a)
                                            <tr class="border-bottom border-light">
                                                <td style="display: none;">{{ $o_a->IdOrdens }}</td>
                                                <td class="py-3 px-4 fw-bold text-dark">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="fa fa-utensils text-muted small"></i>
                                                        <span>Mesa #{{ $o_a->IdMesa }}</span>
                                                    </div>
                                                </td>
                                                <td class="py-3 px-4">
                                                    @if ($o_a->IdEstadoOrdens == 1)
                                                        <span class="badge px-2 py-1 fw-semibold"
                                                            style="background-color: #FFEDD5; color: #C2410C;">
                                                            En Proceso
                                                        </span>
                                                    @elseif ($o_a->IdEstadoOrdens == 2)
                                                        <span class="badge px-2 py-1 fw-semibold"
                                                            style="background-color: #DCFCE7; color: #15803D;">
                                                            Atendida
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="py-3 px-4 text-muted small">
                                                    {{ date('d-m-Y H:i', strtotime($o_a->created_at)) }}
                                                </td>

                                                <td class="py-3 px-4 text-center">
                                                    <div class="d-inline-flex align-items-center gap-1" role="group">
                                                        <form action="{{ route('ordens.show', $o_a->IdOrdens) }}"
                                                            method="GET" class="m-0">
                                                            <button type="submit"
                                                                class="btn btn-sm btn-outline-success px-2 py-1 rounded-2"
                                                                title="Ver Detalle Historial">
                                                                <i class="fa fa-eye"></i> Detalles
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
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
    <link rel="stylesheet" href="{{ asset('css/mystyles.css') }}">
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

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #EA580C !important;
            border-color: #EA580C !important;
            color: white !important;
            border-radius: 4px;
        }
    </style>
@stop

@section('js')
    <!-- Cargar SweetAlert2 desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Cargar scripts globales corporativos -->
    <script src="{{ asset('js/myscripts.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Inicializar DataTables de forma independiente
            $('#tblOrdensActivas').DataTable({
                responsive: true,
                autoWidth: false,
                "language": {
                    "lengthMenu": "Mostrar _MENU_ registros por página",
                    "zeroRecords": "No se encontraron órdenes activas",
                    "info": "Mostrando la página _PAGE_ de _PAGES_",
                    "infoEmpty": "No hay registros disponibles",
                    "infoFiltered": "(filtrado de _MAX_ registros totales)",
                    "search": "Buscar:",
                    "paginate": {
                        'next': 'Siguiente',
                        'previous': 'Anterior'
                    }
                }
            });

            $('#tblOrdensHistorial').DataTable({
                responsive: true,
                autoWidth: false,
                "language": {
                    "lengthMenu": "Mostrar _MENU_ registros por página",
                    "zeroRecords": "No se encontraron órdenes en el historial",
                    "info": "Mostrando la página _PAGE_ de _PAGES_",
                    "infoEmpty": "No hay registros disponibles",
                    "infoFiltered": "(filtrado de _MAX_ registros totales)",
                    "search": "Buscar:",
                    "paginate": {
                        'next': 'Siguiente',
                        'previous': 'Anterior'
                    }
                }
            });

            // Inicializar botón de eliminar seguro mediante myscripts.js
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
@stop
