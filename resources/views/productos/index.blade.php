@extends('adminlte::page')

@section('title', 'Gestión de Productos')

@section('plugins.Datatables', true)

@section('content_header')
@stop

@section('content')
    <section class="section py-4">
        <!-- Header de la vista de Productos -->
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
                            Gestión de Productos
                        </h3>

                        <p class="dashboard-description mb-0">
                            Administra el inventario, precios y unidades de medida del sistema.
                        </p>

                    </div>

                </div>

                <!-- Acciones Principales -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3 mt-md-0">


                    @can('crear-producto')
                        <button
                            class="btn text-white d-inline-flex align-items-center gap-2 px-4 py-2 rounded-3 shadow-sm fw-semibold transition-all"
                            data-toggle="modal" data-target="#CrearProducto"
                            style="background-color: #EA580C; border-color: #EA580C;">

                            <i class="fa fa-plus"></i>
                            <span>Nuevo Producto</span>

                        </button>
                    @endcan

                    @can('ver-reporte')
                        <a class="btn btn-outline-danger d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 shadow-sm fw-semibold"
                            href="{{ route('productos.pdf') }}" target="_blank">

                            <i class="fa fa-file-pdf"></i>
                            <span>Exportar PDF</span>

                        </a>
                    @endcan

                </div>

            </div>

        </div>


        <!-- Alerta de sesión opcional si se requiere activar -->
        <!--
            @if (session('datos'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa fa-check-circle fs-5"></i>
                        <span>{{ session('datos') }}</span>
                    </div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
    @endif
        -->

        <div class="section-body">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 bg-white">

                    <!-- Incluir Modal de Creación -->
                    @include('productos.ModalCrear')

                    <!-- Tabla de Productos Moderna -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tblProductos">
                            <thead class="text-uppercase fs-7 text-white"
                                style="background-color: #EA580C; font-size: 0.75rem; letter-spacing: 0.5px;">
                                <tr>
                                    <th style="display: none;">ID</th>
                                    <th class="py-3 px-3">Producto</th>
                                    <th class="py-3 px-3">Stock</th>
                                    <th class="py-3 px-3">Unidad de Medida</th>
                                    <th class="py-3 px-3">Precio (S/.)</th>
                                    <th class="py-3 px-3 text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($productos as $item)
                                    <tr class="border-bottom border-light">
                                        <td style="display: none;">{{ $item->IdProducto }}</td>
                                        <td class="py-3 px-3 fw-semibold text-dark">{{ $item->NombreProducto }}</td>
                                        <td class="py-3 px-3">
                                            <span class="badge bg-light text-dark border px-2 py-1 fw-bold">
                                                {{ $item->Stock }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-secondary">{{ $item->DescripcionUM }}</td>
                                        <td class="py-3 px-3 fw-bold text-success">S/.
                                            {{ number_format($item->PrecioProducto, 2) }}</td>
                                        <td class="py-3 px-3 text-end">
                                            <div class="d-flex justify-content-end gap-2" role="group">
                                                @can('editar-producto')
                                                    <a class="btn btn-sm btn-light text-primary border rounded-3 px-3 py-1.5 d-inline-flex align-items-center gap-1 transition-all"
                                                        href="{{ route('productos.edit', $item->IdProducto) }}"
                                                        title="Editar producto">
                                                        <i class="fa fa-edit"></i> <span
                                                            class="d-none d-xl-inline">Editar</span>
                                                    </a>
                                                @endcan

                                                <form class="formEliminar m-0"
                                                    action="{{ route('productos.destroy', $item->IdProducto) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    @can('borrar-producto')
                                                        <button type="submit"
                                                            class="btn btn-sm btn-light text-danger border rounded-3 px-3 py-1.5 d-inline-flex align-items-center gap-1 btnEliminar transition-all"
                                                            title="Eliminar producto">
                                                            <i class="fa fa-trash"></i> <span
                                                                class="d-none d-xl-inline">Borrar</span>
                                                        </button>
                                                    @endcan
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
    </section>
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/MyStyles.css') }}">
    <!-- DataTables CSS moderno -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
    <style>
        /* Ajustes visuales personalizados para DataTables y componentes */
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 0.375rem 0.75rem;
            outline: none;
            box-shadow: none;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #EA580C;
        }

        .table> :not(caption)>*>* {
            padding: 0.85rem 0.5rem;
        }
    </style>
@stop

@section('js')
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <!-- Cargar SweetAlert2 desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#tblProductos').DataTable({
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

            // Manejar el clic del botón de eliminar con SweetAlert2 optimizado
            $(document).on('click', '.btnEliminar', function(event) {
                event.preventDefault();
                const form = $(this).closest('form');
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "¡Esta acción eliminará el producto del sistema permanentemente!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#EA580C',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, borrar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true,
                    borderRadius: '1rem'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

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
