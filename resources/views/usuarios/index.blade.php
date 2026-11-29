@extends('adminlte::page')

@section('title', 'Usuarios')

@section('plugins.Datatables', true)

@section('content_header')
@stop

@section('content')
    <section class="section py-4">

        <!-- Header del Dashboard de Usuarios -->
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
                            Gestión de Usuarios
                        </h3>

                        <p class="dashboard-description mb-0">
                            Administra los usuarios del sistema, sus correos y los roles asignados.
                        </p>

                    </div>

                </div>

                <!-- Acciones Principales -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3 mt-md-0">

                    @can('crear-usuario')
                        <a class="btn text-white px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 fw-semibold"
                            href="{{ route('usuarios.create') }}" style="background-color: #EA580C; border-color: #EA580C;">

                            <i class="fa fa-plus"></i>
                            <span>Nuevo Usuario</span>

                        </a>
                    @endcan

                </div>

            </div>

        </div>

        @can('crear-usuario')
            <div class="section-body">
                <div class="row">
                    <div class="col-lg-12">

                        <!-- Tarjeta Contenedora Principal -->
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="card-body p-4">

                                <!-- Tabla Estilizada y Responsiva -->
                                <div class="table-responsive rounded-3 border border-secondary border-opacity-10">
                                    <table class="table table-hover align-middle mb-0" id="tblUsuarios">
                                        <thead class="text-uppercase text-white"
                                            style="background-color: #EA580C; font-size: 0.75rem; letter-spacing: 0.5px;">
                                            <tr>
                                                <th style="display: none;">ID</th>
                                                <th class="py-3 px-4">Nombre</th>
                                                <th class="py-3 px-4">E-mail</th>
                                                <th class="py-3 px-4">Rol</th>
                                                <th class="py-3 px-4 text-center">Acciones</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($usuarios as $usuario)
                                                <tr class="border-bottom border-light">
                                                    <td style="display: none;">{{ $usuario->id }}</td>

                                                    <td class="py-3 px-4 fw-bold text-dark">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <i class="fa fa-user text-muted small"></i>
                                                            <span>{{ $usuario->name }}</span>
                                                        </div>
                                                    </td>

                                                    <td class="py-3 px-4 text-muted">
                                                        {{ $usuario->email }}
                                                    </td>

                                                    <td class="py-3 px-4">
                                                        @if (!empty($usuario->getRoleNames()))
                                                            <div class="d-flex flex-wrap gap-1">
                                                                @foreach ($usuario->getRoleNames() as $rolNombre)
                                                                    <span class="badge px-2 py-1 rounded-2 fw-semibold"
                                                                        style="background-color: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA;">
                                                                        {{ $rolNombre }}
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </td>

                                                    <td class="py-3 px-4 text-center">
                                                        <div class="d-inline-flex align-items-center gap-1" role="group">
                                                            @can('crear-usuario')
                                                                <a class="btn btn-sm btn-outline-info px-2 py-1 rounded-2"
                                                                    href="{{ route('usuarios.edit', $usuario->id) }}"
                                                                    title="Editar Usuario">
                                                                    <i class="fa fa-edit"></i> Editar
                                                                </a>
                                                            @endcan

                                                            @can('borrar-usuario')
                                                                {!! Form::open([
                                                                    'method' => 'DELETE',
                                                                    'route' => ['usuarios.destroy', $usuario->id],
                                                                    'class' => 'formEliminar d-inline m-0',
                                                                ]) !!}
                                                                {!! Form::button('<i class="fa fa-trash"></i> Borrar', [
                                                                    'type' => 'submit',
                                                                    'class' => 'btn btn-sm btn-outline-danger px-2 py-1 rounded-2 btnEliminar',
                                                                    'title' => 'Eliminar Usuario',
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
        @endcan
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
        function decodificarEntidadesHtml(texto) {
            if (!texto || typeof texto !== 'string') return texto;
            const textarea = document.createElement('textarea');
            textarea.innerHTML = texto;
            return textarea.value;
        }

        $(document).ready(function() {
            $('#tblUsuarios').DataTable({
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

            const successMsg = decodificarEntidadesHtml(@json(session('success')));
            const errorMsg = decodificarEntidadesHtml(@json(session('error')));

            if (typeof mostrarAlertaFlash === 'function') {
                mostrarAlertaFlash(successMsg, errorMsg);
            } else if (successMsg) {
                Swal.fire({
                    title: '¡Éxito!',
                    text: successMsg,
                    icon: 'success',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#EA580C'
                });
            } else if (errorMsg) {
                Swal.fire({
                    title: 'Error',
                    text: errorMsg,
                    icon: 'error',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#EA580C'
                });
            }
        });
    </script>
@stop
