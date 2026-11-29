@extends('adminlte::page')

@section('title', 'Roles')

@section('plugins.Datatables', true)

@section('content_header')
@stop

@section('content')
    <section class="section py-4">

        <!-- Header de la sección Roles -->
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
                            Gestión de Roles
                        </h3>

                        <p class="dashboard-description mb-0">
                            Administra los roles del sistema y los permisos asociados a cada perfil.
                        </p>

                    </div>

                </div>

                <!-- Acciones Principales -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3 mt-md-0">

                    @can('crear-rol')
                        <a class="btn text-white px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 fw-semibold"
                            href="{{ route('roles.create') }}" style="background-color: #EA580C; border-color: #EA580C;">

                            <i class="fa fa-plus"></i>
                            <span>Nuevo Rol</span>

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
                                <table class="table table-hover align-middle mb-0" id="tblRoles">
                                    <thead class="text-uppercase text-white"
                                        style="background-color: #EA580C; font-size: 0.75rem; letter-spacing: 0.5px;">
                                        <tr>
                                            <th class="py-3 px-4">Rol</th>
                                            <th class="py-3 px-4 text-center">Acciones</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($roles as $role)
                                            <tr class="border-bottom border-light">
                                                <td class="py-3 px-4 fw-bold text-dark">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="fa fa-user-shield text-muted small"></i>
                                                        <span>{{ $role->name }}</span>
                                                    </div>
                                                </td>

                                                <td class="py-3 px-4 text-center">
                                                    <div class="d-inline-flex align-items-center gap-1" role="group">

                                                        @can('editar-rol')
                                                            <a class="btn btn-sm btn-outline-info px-2 py-1 rounded-2"
                                                                href="{{ route('roles.edit', $role->id) }}" title="Editar Rol">
                                                                <i class="fa fa-edit"></i> Editar
                                                            </a>
                                                        @endcan

                                                        @can('borrar-rol')
                                                            {!! Form::open([
                                                                'method' => 'DELETE',
                                                                'route' => ['roles.destroy', $role->id],
                                                                'class' => 'formEliminar d-inline m-0',
                                                            ]) !!}
                                                            {!! Form::button('<i class="fa fa-trash"></i> Borrar', [
                                                                'type' => 'submit',
                                                                'class' => 'btn btn-sm btn-outline-danger px-2 py-1 rounded-2 btnEliminar',
                                                                'title' => 'Eliminar Rol',
                                                            ]) !!}
                                                            {!! Form::close() !!}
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
    <link rel="stylesheet" href="{{ asset('css/MyStyles.css') }}">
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

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #EA580C !important;
            border-color: #EA580C !important;
            color: #ffffff !important;
            border-radius: 4px;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 12px;
        }

        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 12px;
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
            $('#tblRoles').DataTable({
                responsive: true,
                autoWidth: false,
                language: {
                    lengthMenu: "Mostrar _MENU_ registros por página",
                    zeroRecords: "Registro no encontrado",
                    info: "Mostrando la página _PAGE_ de _PAGES_",
                    infoEmpty: "No hay registros disponibles",
                    infoFiltered: "(filtrado de _MAX_ registros totales)",
                    search: "Buscar:",
                    paginate: {
                        next: 'Siguiente',
                        previous: 'Anterior'
                    }
                }
            });

            // Inicializar botón de eliminación seguro mediante myscripts.js
            if (typeof inicializarEliminarBoton === 'function') {
                inicializarEliminarBoton('.btnEliminar');
            } else {
                $(document).on('click', '.btnEliminar', function(event) {
                    event.preventDefault();
                    const form = $(this).closest('form');
                    Swal.fire({
                        title: '¿Estás seguro?',
                        text: "¡No podrás revertir esto!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#EA580C',
                        cancelButtonColor: '#64748B',
                        confirmButtonText: 'Sí, borrar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            }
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
