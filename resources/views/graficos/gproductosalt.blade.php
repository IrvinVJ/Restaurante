@extends('adminlte::page')

@section('title', 'Gráficos y Estadísticas')

@section('content_header')
@stop

@section('content')
    <section class="section py-4">

        <!-- Header del Dashboard de Estadísticas -->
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
                            Panel de Estadísticas y Gráficos
                        </h3>

                        <p class="dashboard-description mb-0">
                            Visualiza el comportamiento del inventario, ingresos, ventas y demanda del restaurante.
                        </p>

                    </div>

                </div>

            </div>

        </div>

        @can('ver-reporte')
            <div class="section-body">

                <!-- Gráfico Principal: Producto vs Stock -->
                <div class="row mb-4">
                    <div class="col-lg-12">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                    <i class="fa fa-chart-bar" style="color: #EA580C;"></i>
                                    <h5 class="fw-bold text-dark m-0" style="font-size: 1rem;">Producto vs Stock Actual</h5>
                                </div>
                                <div style="position: relative; height: 320px; width: 100%;">
                                    <canvas id="myChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fila 2: Gastos vs Fechas & Ventas vs Fechas -->
                <div class="row mb-4">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                    <i class="fa fa-chart-line" style="color: #EA580C;"></i>
                                    <h5 class="fw-bold text-dark m-0" style="font-size: 1rem;">Gastos vs Fechas</h5>
                                </div>
                                <div style="position: relative; height: 280px; width: 100%;">
                                    <canvas id="ChartGastos"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                    <i class="fa fa-chart-bar" style="color: #EA580C;"></i>
                                    <h5 class="fw-bold text-dark m-0" style="font-size: 1rem;">Ventas Totales vs Fechas</h5>
                                </div>
                                <div style="position: relative; height: 280px; width: 100%;">
                                    <canvas id="ChartVentas"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fila 3: Platos con Mayor Demanda & Atenciones Diarias -->
                <div class="row">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                    <i class="fa fa-utensils" style="color: #EA580C;"></i>
                                    <h5 class="fw-bold text-dark m-0" style="font-size: 1rem;">Platos con Mayor Demanda</h5>
                                </div>
                                <div style="position: relative; height: 280px; width: 100%;">
                                    <canvas id="ChartPlatos"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                    <i class="fa fa-calendar-check" style="color: #EA580C;"></i>
                                    <h5 class="fw-bold text-dark m-0" style="font-size: 1rem;">Número de Atenciones Diarias</h5>
                                </div>
                                <div style="position: relative; height: 280px; width: 100%;">
                                    <canvas id="ChartAtenciones"></canvas>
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
    <link rel="stylesheet" href="/css/admin_custom.css">
    <link rel="stylesheet" href="{{ asset('css/MyStyles.css') }}">
    <style>
        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08) !important;
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- 1. Gráfico: Producto vs Stock -->
    <script>
        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    @foreach ($productos as $item)
                        '{{ $item->NombreProducto }}',
                    @endforeach
                ],
                datasets: [{
                    label: 'Stock Actual',
                    data: [
                        @foreach ($productos as $item)
                            '{{ $item->Stock }}',
                        @endforeach
                    ],
                    backgroundColor: 'rgba(234, 88, 12, 0.2)',
                    borderColor: '#EA580C',
                    borderWidth: 2,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.04)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>

    <!-- 2. Gráfico: Gastos vs Fechas -->
    <script>
        var ctxGastos = document.getElementById('ChartGastos').getContext('2d');
        var ChartGastos = new Chart(ctxGastos, {
            type: 'line',
            data: {
                labels: [
                    @foreach ($ingresos as $item)
                        '{{ date('d-m-Y', strtotime($item->created_at)) }}',
                    @endforeach
                ],
                datasets: [{
                    label: 'Gastos (S/.)',
                    data: [
                        @foreach ($total as $item)
                            '{{ $item->total }}',
                        @endforeach
                    ],
                    borderColor: '#EA580C',
                    backgroundColor: 'rgba(234, 88, 12, 0.08)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.04)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>

    <!-- 3. Gráfico: Ventas vs Fechas -->
    <script>
        var ctxVentas = document.getElementById('ChartVentas').getContext('2d');
        var ChartVentasBar = new Chart(ctxVentas, {
            type: 'bar',
            data: {
                labels: [
                    @foreach ($ventas as $item)
                        '{{ date('d-m-Y', strtotime($item->created_at)) }}',
                    @endforeach
                ],
                datasets: [{
                    label: 'Total Ventas (S/.)',
                    data: [
                        @foreach ($total_ventas as $item)
                            '{{ $item->total }}',
                        @endforeach
                    ],
                    backgroundColor: 'rgba(15, 23, 42, 0.1)',
                    borderColor: '#0F172A',
                    borderWidth: 2,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.04)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>

    <!-- 4. Gráfico: Platos con Mayor Demanda -->
    <script>
        var ctxPlatos = document.getElementById('ChartPlatos').getContext('2d');
        var ChartPlatosBar = new Chart(ctxPlatos, {
            type: 'bar',
            data: {
                labels: [
                    @foreach ($platos as $item)
                        '{{ $item->NombrePlato }}',
                    @endforeach
                ],
                datasets: [{
                    label: 'Unidades Pedidas',
                    data: [
                        @foreach ($total_platos as $item)
                            '{{ $item->cant_platos_pedidos }}',
                        @endforeach
                    ],
                    backgroundColor: 'rgba(234, 88, 12, 0.2)',
                    borderColor: '#EA580C',
                    borderWidth: 2,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.04)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>

    <!-- 5. Gráfico: N° Atenciones Diarias -->
    <script>
        var ctxAtenciones = document.getElementById('ChartAtenciones').getContext('2d');
        var dataValues = [
            @foreach ($orden_fecha as $item)
                '{{ $item->cantidad }}',
            @endforeach
        ];
        var labelsAtenciones = [
            @foreach ($orden_fecha as $item)
                '{{ $item->fechas }}',
            @endforeach
        ];

        var myLineChart = new Chart(ctxAtenciones, {
            type: 'line',
            data: {
                labels: labelsAtenciones,
                datasets: [{
                    label: 'Atenciones Diarias',
                    data: dataValues,
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.08)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.04)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
@stop
