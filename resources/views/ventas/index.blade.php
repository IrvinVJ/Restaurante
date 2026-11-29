@extends('adminlte::page')

@section('title', 'Ventas')

@section('plugins.Datatables', true)

@section('content_header')
@stop

@section('content')
    <section class="section py-4">

        <!-- Header de la seccion Ventas -->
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
                            Gestión de Ventas
                        </h3>

                        <p class="dashboard-description mb-0">
                            Administra el registro de comprobantes, pagos y estado de las transacciones.
                        </p>

                    </div>

                </div>

                <!-- Acciones Principales -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3 mt-md-0">

                    @can('ver-reporte')
                        <a class="btn btn-outline-danger px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 fw-semibold"
                            href="{{ route('ventas.pdf') }}" target="_blank">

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

                    <!-- Tarjeta Contenedora Principal -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4">

                            <!-- Tabla Estilizada y Responsiva -->
                            <div class="table-responsive rounded-3 border border-secondary border-opacity-10">
                                <table class="table table-hover align-middle mb-0" id="tblVentas">
                                    <thead class="text-uppercase text-white"
                                        style="background-color: #EA580C; font-size: 0.75rem; letter-spacing: 0.5px;">
                                        <tr>
                                            <th style="display: none;">ID</th>
                                            <th class="py-3 px-4">Orden</th>
                                            <th class="py-3 px-4">Estado</th>
                                            <th class="py-3 px-4">Tipo Documento</th>
                                            <th class="py-3 px-4 text-center">Acciones</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($ventas as $item)
                                            <tr class="border-bottom border-light">
                                                <td style="display: none;">{{ $item->IdVenta }}</td>
                                                <td class="py-3 px-4 fw-bold text-dark">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="fa fa-receipt text-muted small"></i>
                                                        <span>Orden #{{ $item->IdOrdens }}</span>
                                                    </div>
                                                </td>

                                                <!-- Estado de Venta -->
                                                <td class="py-3 px-4">
                                                    @if ($item->IdEstadoVentas == 1)
                                                        <span class="badge px-2 py-1 fw-semibold"
                                                            style="background-color: #FFEDD5; color: #C2410C;">
                                                            Pendiente
                                                        </span>
                                                    @elseif ($item->IdEstadoVentas == 2)
                                                        <span class="badge px-2 py-1 fw-semibold"
                                                            style="background-color: #DCFCE7; color: #15803D;">
                                                            Realizada
                                                        </span>
                                                    @endif
                                                </td>

                                                <!-- Tipo de Documento -->
                                                <td class="py-3 px-4">
                                                    @if ($item->IdTipoDocumento == 1)
                                                        <span
                                                            class="badge bg-light text-dark border px-2 py-1">Recibo</span>
                                                    @elseif ($item->IdTipoDocumento == 2)
                                                        <span
                                                            class="badge bg-light text-dark border px-2 py-1">Nota de Venta</span>
                                                    @endif
                                                </td>

                                                <!-- Acciones -->
                                                <td class="py-3 px-4 text-center">
                                                    <div class="d-inline-flex align-items-center gap-1" role="group">

                                                        <!-- Botón Editar -->
                                                        @can('editar-venta')
                                                            <a class="btn btn-sm btn-outline-info px-2 py-1 rounded-2"
                                                                href="{{ route('ventas.edit', $item->IdVenta) }}"
                                                                title="Editar Venta">
                                                                <i class="fa fa-edit"></i> Editar
                                                            </a>
                                                        @endcan

                                                        <!-- Botón Ticket (Solo si está realizada) -->
                                                        @if ($item->IdEstadoVentas == 2)
                                                            <a class="btn btn-sm btn-outline-success px-2 py-1 rounded-2"
                                                                href="{{ route('ventas.show', $item->IdVenta) }}"
                                                                title="Imprimir Ticket">
                                                                <i class="fa fa-print"></i> Ticket
                                                            </a>
                                                        @endif

                                                        <!-- Botón Borrar -->
                                                        @can('borrar-venta')
                                                            <form action="{{ route('ventas.destroy', $item->IdVenta) }}"
                                                                method="POST" class="formEliminar d-inline m-0">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger px-2 py-1 rounded-2 btnEliminar"
                                                                    title="Eliminar Venta">
                                                                    <i class="fa fa-trash"></i> Borrar
                                                                </button>
                                                            </form>
                                                        @endcan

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

        .btn-outline-info:hover {
            background-color: #0dcaf0;
            color: #000 !important;
        }

        .btn-outline-success:hover {
            background-color: #198754;
            color: #fff !important;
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
            $('#tblVentas').DataTable({
                responsive: true,
                autoWidth: false,
                "language": {
                    "lengthMenu": "Mostrar _MENU_ registros por página",
                    "zeroRecords": "Registro no encontrado",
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

            // Inicializar el botón de eliminación seguro con SweetAlert2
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
