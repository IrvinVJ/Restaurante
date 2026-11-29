@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.Sweetalert2', true)

@section('content_header')
@stop

@section('content')

    <div class="section py-4">


        <!-- Header del Dashboard -->
        <div class="dashboard-header mb-4 p-3 p-md-4 rounded-lg shadow-sm">

            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-center">

                <!-- Logo -->
                <div class="dashboard-logo mb-3 mb-md-0 mr-md-4">
                    <img src="{{ asset('vendor/adminlte/dist/img/logo-venjavtech.svg') }}" alt="Logo VENJAV TECH"
                        class="img-fluid">
                </div>

                <!-- Información del Dashboard -->
                <div class="text-center text-md-left">
                    <span class="dashboard-label">
                        PLATAFORMA DE GESTIÓN EMPRESARIAL
                    </span>

                    <h3 class="dashboard-title mb-1">
                        Panel de Control
                        <span class="text-primary">VENJAV TECH</span>
                    </h3>

                    <p class="dashboard-description mb-0">
                        Resumen general y accesos directos a los módulos del sistema.
                    </p>
                </div>

            </div>

        </div>


        <div class="section-body">
            <div class="row g-4">

                <!-- 1. Usuarios Registrados -->
                @can('ver-usuario')
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <a href="/usuarios" class="text-decoration-none">
                            <div class="card border-0 shadow-sm rounded-4 h-150 stat-card">
                                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-uppercase text-muted fw-bold small d-block mb-1">Usuarios del
                                            Sistema</span>
                                        <h3 class="fw-bold text-dark m-0">{{ $users }}</h3>
                                        <span class="text-primary small fw-semibold mt-2 d-inline-block">Ver gestión <i
                                                class="fa fa-arrow-right ms-1"></i></span>
                                    </div>
                                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center"
                                        style="width: 56px; height: 56px; background-color: #E0E7FF; color: #4338CA;">
                                        <i class="fa fa-user fa-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endcan

                <!-- 2. Compras / Ingresos -->
                @can('ver-ingreso')
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <a href="/ingresos" class="text-decoration-none">
                            <div class="card border-0 shadow-sm rounded-4 h-150 stat-card">
                                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-uppercase text-muted fw-bold small d-block mb-1">Compras
                                            Registradas</span>
                                        <h3 class="fw-bold text-dark m-0">{{ $ingresos }}</h3>
                                        <span class="text-danger small fw-semibold mt-2 d-inline-block">Ver compras <i
                                                class="fa fa-arrow-right ms-1"></i></span>
                                    </div>
                                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center"
                                        style="width: 56px; height: 56px; background-color: #FEE2E2; color: #DC2626;">
                                        <i class="fas fa-tag fa-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endcan

                <!-- 3. Ventas -->
                @can('ver-venta')
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <a href="/ventas" class="text-decoration-none">
                            <div class="card border-0 shadow-sm rounded-4 h-150 stat-card">
                                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-uppercase text-muted fw-bold small d-block mb-1">Ventas
                                            Realizadas</span>
                                        <h3 class="fw-bold text-dark m-0">{{ $ventas }}</h3>
                                        <span class="text-success small fw-semibold mt-2 d-inline-block">Ver ventas <i
                                                class="fa fa-arrow-right ms-1"></i></span>
                                    </div>
                                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center"
                                        style="width: 56px; height: 56px; background-color: #DCFCE7; color: #15803D;">
                                        <i class="fa fa-chart-line fa-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endcan

                <!-- 4. Mesas -->
                @can('ver-mesa')
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <a href="/mesas" class="text-decoration-none">
                            <div class="card border-0 shadow-sm rounded-4 h-150 stat-card">
                                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-uppercase text-muted fw-bold small d-block mb-1">Mesas del
                                            Salón</span>
                                        <h3 class="fw-bold text-dark m-0">{{ $mesas }}</h3>
                                        <span class="small fw-semibold mt-2 d-inline-block" style="color: #9A3412;">Ver mesas <i
                                                class="fa fa-arrow-right ms-1"></i></span>
                                    </div>
                                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center"
                                        style="width: 56px; height: 56px; background-color: #FFEDD5; color: #C2410C;">
                                        <i class="fa fa-table fa-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endcan

                <!-- 5. Pedidos -->
                @can('ver-pedido')
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <a href="/ordens" class="text-decoration-none">
                            <div class="card border-0 shadow-sm rounded-4 h-150 stat-card">
                                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-uppercase text-muted fw-bold small d-block mb-1">Pedidos en
                                            Curso</span>
                                        <h3 class="fw-bold text-dark m-0">{{ $pedidos }}</h3>
                                        <span class="text-info small fw-semibold mt-2 d-inline-block">Ver pedidos <i
                                                class="fa fa-arrow-right ms-1"></i></span>
                                    </div>
                                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center"
                                        style="width: 56px; height: 56px; background-color: #E0F2FE; color: #0369A1;">
                                        <i class="fa fa-pen fa-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endcan

                <!-- 6. Platos -->
                @can('ver-plato')
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <a href="/platos" class="text-decoration-none">
                            <div class="card border-0 shadow-sm rounded-4 h-150 stat-card">
                                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-uppercase text-muted fw-bold small d-block mb-1">Platos en Menú</span>
                                        <h3 class="fw-bold text-dark m-0">{{ $platos }}</h3>
                                        <span class="small fw-semibold mt-2 d-inline-block" style="color: #047857;">Ver platos
                                            <i class="fa fa-arrow-right ms-1"></i></span>
                                    </div>
                                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center"
                                        style="width: 56px; height: 56px; background-color: #D1FAE5; color: #047857;">
                                        <i class="fas fa-utensils fa-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endcan

                <!-- 7. Gráficos y Reportes -->
                @can('ver-reporte')
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <a href="/graficos" class="text-decoration-none">
                            <div class="card border-0 shadow-sm rounded-4 h-150 stat-card"
                                style="border-left: 4px solid #EA580C !important;">
                                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-uppercase text-muted fw-bold small d-block mb-1">Panel
                                            Analítico</span>
                                        <h3 class="fw-bold text-dark m-0">Gráficos</h3>
                                        <span class="small fw-semibold mt-2 d-inline-block" style="color: #EA580C;">Ver
                                            estadísticas <i class="fa fa-arrow-right ms-1"></i></span>
                                    </div>
                                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center text-white shadow-sm"
                                        style="width: 56px; height: 56px; background-color: #EA580C;">
                                        <i class="fa fa-chart-bar fa-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endcan

            </div>
        </div>
    </div>

@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/mystyles.css') }}">
    <style>
        .stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-left: 4px solid transparent;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.08) !important;
        }
    </style>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mostrar bienvenida solo una vez por sesión de pestaña
            if (!sessionStorage.getItem('bienvenida_venjav_mostrada')) {
                const hora = new Date().getHours();
                let saludo = '¡Bienvenido';

                if (hora >= 5 && hora < 12) {
                    saludo = '¡Buenos días';
                } else if (hora >= 12 && hora < 19) {
                    saludo = '¡Buenas tardes';
                } else {
                    saludo = '¡Buenas noches';
                }

                const nombreUsuario = @json(optional(Auth::user())->name ?? 'Usuario');

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: `${saludo}, ${nombreUsuario}!`,
                        html: `
                            <p class="text-muted mb-2" style="font-size: 0.95rem;">
                                Panel de control del sistema de gestión de restaurante <strong>VENJAV TECH</strong>.
                            </p>
                            <span class="badge px-3 py-2 rounded-pill" style="background-color: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA;">
                                Listo para operar
                            </span>
                        `,
                        icon: 'success',
                        confirmButtonText: 'Continuar al panel',
                        confirmButtonColor: '#EA580C',
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown animate__faster'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp animate__faster'
                        }
                    });
                }

                sessionStorage.setItem('bienvenida_venjav_mostrada', 'true');
            }
        });
    </script>
@stop
