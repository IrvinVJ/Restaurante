@extends('adminlte::page')

@section('title', 'Empresas')

@section('content_header')
@stop

@section('content')
    <section class="section py-4">

        <!-- Header de la Sección -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold text-dark m-0" style="letter-spacing: -0.5px;">Gestión de Empresas</h3>
                <p class="text-muted small m-0">Administra la información y logotipos de las empresas registradas</p>
            </div>

            <a href="{{ route('empresas.create') }}"
               class="btn text-white px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 fw-semibold"
               style="background-color: #EA580C; border-color: #EA580C;">
                <i class="fa fa-plus"></i> <span>Nueva Empresa</span>
            </a>
        </div>

        <!-- Tarjeta Principal -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

            <div class="card-header bg-white py-3 px-4 border-bottom border-secondary border-opacity-10">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="fa fa-building" style="color: #EA580C;"></i>
                            <span>Empresas Registradas</span>
                        </h5>
                    </div>

                    <div class="col-md-6 mt-3 mt-md-0">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted px-3">
                                <i class="fa fa-search"></i>
                            </span>
                            <input type="text" id="buscarEmpresa"
                                   class="form-control border-start-0 ps-0 shadow-none bg-light"
                                   placeholder="Buscar empresa, RUC o ubicación...">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tablaEmpresas">
                        <thead class="text-uppercase text-white" style="background-color: #EA580C; font-size: 0.75rem; letter-spacing: 0.5px;">
                            <tr>
                                <th class="py-3 px-3 text-center">N.°</th>
                                <th class="py-3 px-3 text-center">Logo</th>
                                <th class="py-3 px-3">Empresa</th>
                                <th class="py-3 px-3">RUC</th>
                                <th class="py-3 px-3">Dirección</th>
                                <th class="py-3 px-3">Distrito</th>
                                <th class="py-3 px-3">Provincia</th>
                                <th class="py-3 px-3">Departamento</th>
                                <th class="py-3 px-3 text-center" style="min-width: 120px;">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($empresas as $empresa)
                                <tr class="border-bottom border-light">
                                    <td class="py-3 px-3 text-center fw-bold text-dark">
                                        {{ $empresa->IdEmpresa }}
                                    </td>

                                    <td class="py-3 px-3 text-center">
                                        @if (!empty($empresa->LogoEmpresa))
                                            <img src="{{ asset('storage/' . $empresa->LogoEmpresa) }}"
                                                 alt="Logo de {{ $empresa->NombreEmpresa }}"
                                                 class="rounded-2 border border-secondary border-opacity-10 bg-white p-1"
                                                 style="width: 44px; height: 44px; object-fit: contain;">
                                        @else
                                            <div class="d-inline-flex align-items-center justify-content-center rounded-2"
                                                 style="width: 44px; height: 44px; background-color: #FFF7ED; color: #EA580C;">
                                                <i class="fa fa-building"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="py-3 px-3 fw-bold text-dark">
                                        {{ $empresa->NombreEmpresa }}
                                    </td>

                                    <td class="py-3 px-3 text-muted">
                                        {{ $empresa->RucEmpresa ?: '—' }}
                                    </td>

                                    <td class="py-3 px-3 text-muted">
                                        {{ $empresa->DireccionEmpresa ?: '—' }}
                                    </td>

                                    <td class="py-3 px-3 text-muted">
                                        {{ $empresa->DistritoEmpresa ?: '—' }}
                                    </td>

                                    <td class="py-3 px-3 text-muted">
                                        {{ $empresa->ProvinciaEmpresa ?: '—' }}
                                    </td>

                                    <td class="py-3 px-3 text-muted">
                                        {{ $empresa->DepartamentoEmpresa ?: '—' }}
                                    </td>

                                    <td class="py-3 px-3 text-center">
                                        <div class="d-inline-flex align-items-center gap-1" role="group">
                                            <a href="{{ route('empresas.edit', $empresa->IdEmpresa) }}"
                                               class="btn btn-sm btn-outline-info px-2 py-1 rounded-2"
                                               title="Editar empresa">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            <form action="{{ route('empresas.destroy', $empresa->IdEmpresa) }}"
                                                  method="POST"
                                                  class="formEliminar d-inline m-0">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger px-2 py-1 rounded-2 btnEliminar"
                                                        title="Eliminar empresa">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <i class="fa fa-building fa-3x mb-3 d-block" style="color: #CBD5E1;"></i>
                                        No hay empresas registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white py-3 px-4 text-muted border-top border-secondary border-opacity-10">
                <small>
                    Total de empresas: <strong class="text-dark">{{ $empresas->count() }}</strong>
                </small>
            </div>

        </div>
    </section>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <style>
        #tablaEmpresas th,
        #tablaEmpresas td {
            vertical-align: middle;
            white-space: nowrap;
        }

        #tablaEmpresas tbody tr:hover {
            background-color: rgba(234, 88, 12, 0.04);
        }

        .form-control:focus {
            border-color: #EA580C !important;
            box-shadow: 0 0 0 0.2rem rgba(234, 88, 12, 0.15) !important;
            background-color: #ffffff !important;
        }

        .input-group:focus-within .input-group-text {
            border-color: #EA580C !important;
            color: #EA580C !important;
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/myscripts.js') }}"></script>

    <script>
        function decodificarEntidadesHtml(texto) {
            if (!texto || typeof texto !== 'string') return texto;
            const textarea = document.createElement('textarea');
            textarea.innerHTML = texto;
            return textarea.value;
        }

        $(document).ready(function() {
            $('#buscarEmpresa').on('keyup', function() {
                const valor = $(this).val().toLowerCase();

                $('#tablaEmpresas tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(valor) > -1);
                });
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
