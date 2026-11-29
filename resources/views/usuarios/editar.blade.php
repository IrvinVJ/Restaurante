@extends('adminlte::page')

@section('title', 'Editar Usuario')

@section('content_header')
@stop

@section('content')
<section class="section py-4">

    <!-- Header de la Sección -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0" style="letter-spacing: -0.5px;">Gestión de Usuarios</h3>
            <p class="text-muted small m-0">Modifica los datos de acceso y el rol asignado a {{ $user->name }}</p>
        </div>
        <div>
            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary px-3 py-2 rounded-3 shadow-sm fw-semibold d-inline-flex align-items-center gap-2">
                <i class="fa fa-arrow-left"></i> <span>Volver a Usuarios</span>
            </a>
        </div>
    </div>

    <div class="section-body">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- Tarjeta Principal del Formulario -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    <!-- Cabecera de la Tarjeta con Gradiente Anaranjado -->
                    <div class="card-header text-white px-4 py-3" style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);">
                        <h5 class="modal-title fw-bold d-flex align-items-center gap-2 m-0 text-white">
                            <i class="fa fa-user-edit"></i> Editar Usuario: {{ $user->name }}
                        </h5>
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

                            <!-- Alertas de Validación -->
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                                    <div class="fw-bold mb-2">
                                        <i class="fa fa-exclamation-triangle me-1"></i> ¡Revise los campos!
                                    </div>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach ($errors->all() as $error)
                                            <span class="badge bg-danger text-white px-2 py-1">{{ $error }}</span>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            {!! Form::model($user, ['method' => 'PATCH', 'route' => ['usuarios.update', $user->id], 'class' => 'needs-validation', 'novalidate']) !!}
                                <div class="row g-4">

                                    <!-- Nombre -->
                                    <div class="col-md-6 col-12">
                                        <label for="name" class="form-label fw-semibold text-dark small mb-1">
                                            Nombre <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted px-3">
                                                <i class="fa fa-user"></i>
                                            </span>
                                            {!! Form::text('name', null, [
                                                'id' => 'name',
                                                'class' => 'form-control border-start-0 ps-0 shadow-none bg-light',
                                                'placeholder' => 'Nombre completo',
                                                'required' => 'required'
                                            ]) !!}
                                        </div>
                                    </div>

                                    <!-- E-mail -->
                                    <div class="col-md-6 col-12">
                                        <label for="email" class="form-label fw-semibold text-dark small mb-1">
                                            E-mail <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted px-3">
                                                <i class="fa fa-envelope"></i>
                                            </span>
                                            {!! Form::text('email', null, [
                                                'id' => 'email',
                                                'class' => 'form-control border-start-0 ps-0 shadow-none bg-light',
                                                'placeholder' => 'correo@ejemplo.com',
                                                'required' => 'required'
                                            ]) !!}
                                        </div>
                                    </div>

                                    <!-- Password -->
                                    <div class="col-md-6 col-12">
                                        <label for="password" class="form-label fw-semibold text-dark small mb-1">
                                            Password <span class="text-muted fw-normal">(Opcional si no deseas cambiarla)</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted px-3">
                                                <i class="fa fa-lock"></i>
                                            </span>
                                            {!! Form::password('password', [
                                                'id' => 'password',
                                                'class' => 'form-control border-start-0 ps-0 shadow-none bg-light',
                                                'placeholder' => 'Nueva contraseña'
                                            ]) !!}
                                        </div>
                                    </div>

                                    <!-- Confirmar Password -->
                                    <div class="col-md-6 col-12">
                                        <label for="confirm-password" class="form-label fw-semibold text-dark small mb-1">
                                            Confirmar Password
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted px-3">
                                                <i class="fa fa-key"></i>
                                            </span>
                                            {!! Form::password('confirm-password', [
                                                'id' => 'confirm-password',
                                                'class' => 'form-control border-start-0 ps-0 shadow-none bg-light',
                                                'placeholder' => 'Repite la contraseña'
                                            ]) !!}
                                        </div>
                                    </div>

                                    <!-- Roles -->
                                    <div class="col-12">
                                        <label for="roles" class="form-label fw-semibold text-dark small mb-1">
                                            Roles <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted px-3">
                                                <i class="fa fa-user-shield"></i>
                                            </span>
                                            {!! Form::select('roles[]', $roles, $userRole, [
                                                'id' => 'roles',
                                                'class' => 'form-select border-start-0 ps-0 shadow-none bg-light'
                                            ]) !!}
                                        </div>
                                    </div>

                                </div>

                                <!-- Botones de Guardar / Cancelar -->
                                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top border-secondary border-opacity-10">
                                    <a href="{{ route('usuarios.index') }}" class="btn btn-light px-4 py-2 rounded-3 text-secondary fw-semibold border">
                                        Cancelar
                                    </a>
                                    <button type="submit" class="btn text-white px-4 py-2 rounded-3 shadow-sm fw-semibold" id="btnGuardar" style="background-color: #EA580C; border-color: #EA580C;">
                                        <i class="fa fa-save me-1"></i> Guardar Cambios
                                    </button>
                                </div>
                            {!! Form::close() !!}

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
        .form-control:focus, .form-select:focus {
            border-color: #EA580C !important;
            box-shadow: 0 0 0 0.2rem rgba(234, 88, 12, 0.15) !important;
            background-color: #ffffff !important;
        }
        .input-group:focus-within .input-group-text {
            border-color: #EA580C !important;
            color: #EA580C !important;
        }
        #btnGuardar:hover {
            background-color: #C2410C !important;
            border-color: #C2410C !important;
        }
    </style>
@stop

@section('js')
@stop
