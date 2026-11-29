@extends('adminlte::page')

@section('title', 'Platos')

@section('plugins.Datatables', true)

@section('content_header')
@stop

@section('content')
    <section class="section py-4">

        <!-- Header de la vista de Platos y Menú -->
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
                            Gestión de Platos y Menú
                        </h3>

                        <p class="dashboard-description mb-0">
                            Administra el catálogo de platos, precios y categorías del restaurante.
                        </p>

                    </div>

                </div>

                <!-- Acciones Principales -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3 mt-md-0">

                    @can('crear-plato')
                        <button
                            class="btn text-white px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 fw-semibold"
                            data-toggle="modal" data-target="#CrearPlato"
                            style="background-color: #EA580C; border-color: #EA580C;">

                            <i class="fa fa-plus"></i>
                            <span>Nuevo Plato</span>

                        </button>
                    @endcan

                    @can('ver-reporte')
                        <a class="btn btn-outline-danger px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 fw-semibold"
                            href="{{ route('platos.pdf') }}" target="_blank">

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

                            <!-- Modal de Creación -->
                            @include('platos.ModalCrear')

                            <!-- Tabla Estilizada y Responsiva -->
                            <div class="table-responsive rounded-3 border border-secondary border-opacity-10">
                                <table class="table table-hover align-middle mb-0" id="tblPlatos">
                                    <thead class="text-uppercase text-white"
                                        style="background-color: #EA580C; font-size: 0.75rem; letter-spacing: 0.5px;">
                                        <tr>
                                            <th style="display: none;">ID</th>
                                            <th class="py-3 px-4">Plato</th>
                                            <th class="py-3 px-4">Precio</th>
                                            <th class="py-3 px-4">Categoría</th>
                                            <th class="py-3 px-4 text-center">Acciones</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($platos as $item)
                                            <tr class="border-bottom border-light">
                                                <td style="display: none;">{{ $item->IdPlato }}</td>
                                                <td class="py-3 px-4 fw-semibold text-dark">
                                                    <div class="d-flex align-items-center gap-2" style="gap:10px">
                                                        @if ($item->FotoPlato)
                                                            <img src="{{ asset('storage/' . $item->FotoPlato) }}" alt=""
                                                                 style="width:40px;height:40px;object-fit:cover;border-radius:8px;{{ $item->Disponible ? '' : 'filter:grayscale(1);opacity:.6' }}">
                                                        @else
                                                            <i class="fa fa-utensils text-muted small"></i>
                                                        @endif
                                                        <span class="{{ $item->Disponible ? '' : 'text-muted' }}">{{ $item->NombrePlato }}</span>
                                                        @unless ($item->Disponible)
                                                            <span class="badge badge-danger">AGOTADO</span>
                                                        @endunless
                                                    </div>
                                                </td>
                                                <td class="py-3 px-4 fw-bold text-dark">
                                                    S/. {{ number_format($item->PrecioPlato, 2) }}
                                                </td>
                                                <td class="py-3 px-4">
                                                    <span class="badge px-2 py-1 fw-semibold"
                                                        style="background-color: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA;">
                                                        {{ $item->NombreCategoriaPlato }}
                                                    </span>
                                                </td>

                                                <td class="py-3 px-4 text-center">
                                                    <div class="d-inline-flex align-items-center gap-1" role="group">

                                                        <!-- Botón Editar -->
                                                        @can('editar-plato')
                                                            <a class="btn btn-sm btn-outline-info px-2 py-1 rounded-2"
                                                                href="{{ route('platos.edit', $item->IdPlato) }}"
                                                                title="Editar Plato">
                                                                <i class="fa fa-edit"></i> Editar
                                                            </a>

                                                            <form action="{{ route('platos.disponibilidad', $item->IdPlato) }}" method="POST" class="d-inline m-0">
                                                                @csrf
                                                                @if ($item->Disponible)
                                                                    <button type="submit" class="btn btn-sm btn-outline-warning px-2 py-1 rounded-2" title="Marcar como agotado">
                                                                        <i class="fa fa-ban"></i> Agotado
                                                                    </button>
                                                                @else
                                                                    <button type="submit" class="btn btn-sm btn-success px-2 py-1 rounded-2" title="Volver a ofrecer">
                                                                        <i class="fa fa-check"></i> Disponible
                                                                    </button>
                                                                @endif
                                                            </form>
                                                        @endcan

                                                        <!-- Botón Borrar (Clases integradas para myscripts.js) -->
                                                        @can('borrar-plato')
                                                            <form action="{{ route('platos.destroy', $item->IdPlato) }}"
                                                                method="POST" class="formEliminar d-inline m-0">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger px-2 py-1 rounded-2 btnEliminar"
                                                                    title="Eliminar Plato">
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

        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: #fff !important;
        }

        /* Personalización sutil para la paginación de DataTables */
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
            $('#tblPlatos').DataTable({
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
                },
            });

            // Inicializamos el borrado seguro mediante la función global o delegación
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
