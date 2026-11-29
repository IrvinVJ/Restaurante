@extends('adminlte::page')

@section('title', 'Gráficos y Estadísticas')

@section('content_header')
@stop

@section('content')
<div id="stats-dashboard" class="stats-dashboard py-3">
    <div class="stats-hero mb-4">
        <div class="stats-hero__brand">
            <div class="stats-hero__logo">
                <img src="{{ asset('vendor/adminlte/dist/img/logo-venjavtech.svg') }}" alt="VENJAV TECH">
            </div>
            <div class="stats-hero__copy">
                <span class="stats-eyebrow">PLATAFORMA DE GESTIÓN EMPRESARIAL</span>
                <h1>Estadísticas y gráficos</h1>
                <p>Un vistazo al comportamiento del inventario, los ingresos, las ventas y la demanda de tu restaurante.</p>
            </div>
        </div>
        <div class="stats-hero__aside">
            <span class="stats-live-dot"></span>
            <span>Panel de análisis</span>
        </div>
    </div>

    @can('ver-reporte')
        <div class="stats-section-heading">
            <div>
                <span class="stats-eyebrow">RESUMEN VISUAL</span>
                <h2>Rendimiento del negocio</h2>
            </div>
            <span class="stats-section-note"><i class="fas fa-chart-pie"></i> Indicadores del sistema</span>
        </div>

        <div class="stats-grid stats-grid--one mb-4">
            <article class="stats-card">
                <div class="stats-card__header">
                    <div class="stats-card__title-wrap">
                        <span class="stats-card__icon stats-card__icon--orange"><i class="fas fa-boxes"></i></span>
                        <div>
                            <h3>Producto vs. stock actual</h3>
                            <p>Existencias registradas por producto</p>
                        </div>
                    </div>
                    <span class="stats-card__tag">INVENTARIO</span>
                </div>
                <div class="stats-chart stats-chart--large"><canvas id="myChart"></canvas></div>
            </article>
        </div>

        <div class="stats-grid stats-grid--two mb-4">
            <article class="stats-card">
                <div class="stats-card__header">
                    <div class="stats-card__title-wrap">
                        <span class="stats-card__icon stats-card__icon--purple"><i class="fas fa-wallet"></i></span>
                        <div>
                            <h3>Gastos por fecha</h3>
                            <p>Evolución de los gastos registrados</p>
                        </div>
                    </div>
                    <span class="stats-card__tag">GASTOS</span>
                </div>
                <div class="stats-chart"><canvas id="ChartGastos"></canvas></div>
            </article>

            <article class="stats-card">
                <div class="stats-card__header">
                    <div class="stats-card__title-wrap">
                        <span class="stats-card__icon stats-card__icon--blue"><i class="fas fa-chart-bar"></i></span>
                        <div>
                            <h3>Ventas por fecha</h3>
                            <p>Importe total de ventas registradas</p>
                        </div>
                    </div>
                    <span class="stats-card__tag">VENTAS</span>
                </div>
                <div class="stats-chart"><canvas id="ChartVentas"></canvas></div>
            </article>
        </div>

        <div class="stats-grid stats-grid--two">
            <article class="stats-card">
                <div class="stats-card__header">
                    <div class="stats-card__title-wrap">
                        <span class="stats-card__icon stats-card__icon--green"><i class="fas fa-utensils"></i></span>
                        <div>
                            <h3>Platos con mayor demanda</h3>
                            <p>Unidades solicitadas por cada plato</p>
                        </div>
                    </div>
                    <span class="stats-card__tag">DEMANDA</span>
                </div>
                <div class="stats-chart"><canvas id="ChartPlatos"></canvas></div>
            </article>

            <article class="stats-card">
                <div class="stats-card__header">
                    <div class="stats-card__title-wrap">
                        <span class="stats-card__icon stats-card__icon--teal"><i class="fas fa-calendar-check"></i></span>
                        <div>
                            <h3>Atenciones diarias</h3>
                            <p>Cantidad de atenciones por día</p>
                        </div>
                    </div>
                    <span class="stats-card__tag">ATENCIONES</span>
                </div>
                <div class="stats-chart"><canvas id="ChartAtenciones"></canvas></div>
            </article>
        </div>
    @else
        <div class="stats-no-access">
            <i class="fas fa-lock"></i>
            <h3>Acceso restringido</h3>
            <p>No tienes permisos para visualizar los reportes estadísticos.</p>
        </div>
    @endcan
</div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <link rel="stylesheet" href="{{ asset('css/mystyles.css') }}">
    <style>
        #stats-dashboard {
            --stats-primary: #ea580c;
            --stats-ink: #172033;
            --stats-muted: #788397;
            --stats-border: #e9edf3;
            color: var(--stats-ink);
        }
        #stats-dashboard .stats-hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 28px 32px;
            overflow: hidden;
            border: 1px solid #f1e6df;
            border-radius: 18px;
            background: linear-gradient(115deg, #fff 0%, #fff8f3 58%, #fff1e8 100%);
            box-shadow: 0 8px 28px rgba(31, 41, 55, .045);
        }
        #stats-dashboard .stats-hero::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            right: 7%;
            top: -145px;
            border: 35px solid rgba(234, 88, 12, .055);
            border-radius: 50%;
            pointer-events: none;
        }
        #stats-dashboard .stats-hero__brand { display: flex; align-items: center; gap: 25px; min-width: 0; }
        #stats-dashboard .stats-hero__logo {
            display: flex; align-items: center; justify-content: center;
            width: 112px; height: 88px; flex: 0 0 112px;
            padding: 12px; border: 1px solid rgba(234,88,12,.10); border-radius: 14px;
            background: #fff;
        }
        #stats-dashboard .stats-hero__logo img { max-width: 100%; max-height: 100%; object-fit: contain; }
        #stats-dashboard .stats-eyebrow { display: block; margin-bottom: 7px; color: var(--stats-primary); font-size: .67rem; font-weight: 800; letter-spacing: 1.65px; }
        #stats-dashboard .stats-hero h1 { margin: 0 0 8px; color: #172033; font-size: clamp(1.45rem, 2.4vw, 2rem); font-weight: 800; letter-spacing: -.7px; }
        #stats-dashboard .stats-hero p { max-width: 650px; margin: 0; color: #687386; font-size: .91rem; line-height: 1.65; }
        #stats-dashboard .stats-hero__aside {
            z-index: 1; display: inline-flex; align-items: center; gap: 9px; flex: 0 0 auto;
            padding: 10px 14px; border: 1px solid #f3dfd2; border-radius: 30px;
            background: rgba(255,255,255,.8); color: #8a4a27; font-size: .78rem; font-weight: 700;
        }
        #stats-dashboard .stats-live-dot { width: 8px; height: 8px; border-radius: 50%; background: #16a36a; box-shadow: 0 0 0 4px rgba(22,163,106,.12); }
        #stats-dashboard .stats-section-heading { display: flex; justify-content: space-between; align-items: end; gap: 16px; margin: 30px 2px 17px; }
        #stats-dashboard .stats-section-heading .stats-eyebrow { margin-bottom: 4px; }
        #stats-dashboard .stats-section-heading h2 { margin: 0; color: #172033; font-size: 1.25rem; font-weight: 800; }
        #stats-dashboard .stats-section-note { color: #8993a3; font-size: .78rem; font-weight: 600; }
        #stats-dashboard .stats-section-note i { margin-right: 5px; color: var(--stats-primary); }
        #stats-dashboard .stats-grid { display: grid; gap: 20px; }
        #stats-dashboard .stats-grid--one { grid-template-columns: minmax(0, 1fr); }
        #stats-dashboard .stats-grid--two { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        #stats-dashboard .stats-card {
            min-width: 0; padding: 22px 23px 18px; border: 1px solid var(--stats-border);
            border-radius: 16px; background: #fff; box-shadow: 0 5px 20px rgba(31,41,55,.035);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }
        #stats-dashboard .stats-card:hover { transform: translateY(-2px); border-color: #f1d7c7; box-shadow: 0 12px 28px rgba(31,41,55,.075); }
        #stats-dashboard .stats-card__header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 17px; border-bottom: 1px solid #f0f2f6; }
        #stats-dashboard .stats-card__title-wrap { display: flex; align-items: center; gap: 12px; min-width: 0; }
        #stats-dashboard .stats-card__icon { display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px; flex: 0 0 42px; border-radius: 12px; font-size: 1rem; }
        #stats-dashboard .stats-card__icon--orange { color: #e85b16; background: #fff0e7; }
        #stats-dashboard .stats-card__icon--purple { color: #7954c8; background: #f1edff; }
        #stats-dashboard .stats-card__icon--blue { color: #3478d4; background: #eaf2ff; }
        #stats-dashboard .stats-card__icon--green { color: #23966b; background: #e8f7f0; }
        #stats-dashboard .stats-card__icon--teal { color: #168d91; background: #e5f7f6; }
        #stats-dashboard .stats-card h3 { margin: 0 0 4px; color: #202a3b; font-size: .96rem; font-weight: 750; }
        #stats-dashboard .stats-card__header p { margin: 0; color: #8a94a4; font-size: .76rem; }
        #stats-dashboard .stats-card__tag { flex: 0 0 auto; padding: 6px 9px; border-radius: 6px; background: #f7f8fa; color: #8791a1; font-size: .59rem; font-weight: 800; letter-spacing: .8px; }
        #stats-dashboard .stats-chart { position: relative; width: 100%; height: 275px; padding-top: 17px; }
        #stats-dashboard .stats-chart--large { height: 350px; }
        #stats-dashboard .stats-no-access { padding: 55px 20px; border: 1px solid var(--stats-border); border-radius: 16px; background: #fff; text-align: center; }
        #stats-dashboard .stats-no-access > i { color: #ea580c; font-size: 2rem; }
        #stats-dashboard .stats-no-access h3 { margin: 14px 0 6px; font-size: 1.1rem; font-weight: 800; }
        #stats-dashboard .stats-no-access p { margin: 0; color: #788397; }
        @media (max-width: 991.98px) {
            #stats-dashboard .stats-hero { align-items: flex-start; }
            #stats-dashboard .stats-hero__aside { display: none; }
            #stats-dashboard .stats-grid--two { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 575.98px) {
            #stats-dashboard .stats-hero { padding: 21px 18px; }
            #stats-dashboard .stats-hero__brand { align-items: flex-start; flex-direction: column; gap: 15px; }
            #stats-dashboard .stats-hero__logo { width: 90px; height: 66px; flex-basis: 66px; }
            #stats-dashboard .stats-hero p { font-size: .83rem; }
            #stats-dashboard .stats-section-heading { align-items: flex-start; flex-direction: column; }
            #stats-dashboard .stats-card { padding: 17px 15px 14px; }
            #stats-dashboard .stats-card__tag { display: none; }
            #stats-dashboard .stats-chart { height: 250px; }
            #stats-dashboard .stats-chart--large { height: 300px; }
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chartFont = { family: "'Nunito', 'Segoe UI', sans-serif", size: 11 };
            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', align: 'end', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 7, boxHeight: 7, padding: 18, color: '#748094', font: chartFont } },
                    tooltip: { backgroundColor: '#172033', padding: 11, cornerRadius: 8, titleFont: { weight: '600' }, bodyFont: chartFont, displayColors: true }
                },
                scales: {
                    x: { grid: { display: false }, border: { display: false }, ticks: { color: '#929bad', font: chartFont, maxRotation: 0, autoSkip: true } },
                    y: { beginAtZero: true, border: { display: false, dash: [3, 4] }, grid: { color: '#edf0f4', drawTicks: false }, ticks: { color: '#929bad', padding: 10, font: chartFont } }
                }
            };

            const makeGradient = (ctx, color, alpha) => {
                const gradient = ctx.createLinearGradient(0, 0, 0, ctx.canvas.height || 300);
                gradient.addColorStop(0, color.replace('ALPHA', alpha));
                gradient.addColorStop(1, color.replace('ALPHA', '0.015'));
                return gradient;
            };
            const createChart = (id, type, labels, dataset, extraOptions = {}) => {
                const canvas = document.getElementById(id);
                if (!canvas) return;
                new Chart(canvas.getContext('2d'), {
                    type,
                    data: { labels, datasets: [dataset] },
                    options: { ...commonOptions, ...extraOptions }
                });
            };

            const productosLabels = @json($productos->pluck('NombreProducto')->values());
            const productosStock = @json($productos->pluck('Stock')->values());
            createChart('myChart', 'bar', productosLabels, {
                label: 'Stock actual', data: productosStock, backgroundColor: 'rgba(234, 88, 12, .72)',
                hoverBackgroundColor: '#c94b0b', borderRadius: 6, borderSkipped: false, maxBarThickness: 34
            });

            const gastosLabels = [
                @foreach ($ingresos as $item)
                    @json(date('d-m-Y', strtotime($item->created_at))),
                @endforeach
            ];
            const gastosValues = [
                @foreach ($total as $item)
                    {{ is_numeric($item->total) ? $item->total : 0 }},
                @endforeach
            ];
            const gastosCanvas = document.getElementById('ChartGastos');
            if (gastosCanvas) {
                createChart('ChartGastos', 'line', gastosLabels, {
                    label: 'Gastos (S/.)', data: gastosValues, borderColor: '#8b65d6',
                    backgroundColor: makeGradient(gastosCanvas.getContext('2d'), 'rgba(139, 101, 214, ALPHA)', '.18'),
                    borderWidth: 2.5, pointRadius: 3, pointHoverRadius: 6, pointBackgroundColor: '#fff',
                    pointBorderColor: '#8b65d6', pointBorderWidth: 2, fill: true, tension: .38
                });
            }

            const ventasLabels = [
                @foreach ($ventas as $item)
                    @json(date('d-m-Y', strtotime($item->created_at))),
                @endforeach
            ];
            const ventasValues = [
                @foreach ($total_ventas as $item)
                    {{ is_numeric($item->total) ? $item->total : 0 }},
                @endforeach
            ];
            createChart('ChartVentas', 'bar', ventasLabels, {
                label: 'Ventas totales (S/.)', data: ventasValues, backgroundColor: 'rgba(52, 120, 212, .72)',
                hoverBackgroundColor: '#2864b5', borderRadius: 6, borderSkipped: false, maxBarThickness: 34
            });

            const platosLabels = @json($platos->pluck('NombrePlato')->values());
            const platosValues = [
                @foreach ($total_platos as $item)
                    {{ is_numeric($item->cant_platos_pedidos) ? $item->cant_platos_pedidos : 0 }},
                @endforeach
            ];
            createChart('ChartPlatos', 'bar', platosLabels, {
                label: 'Unidades pedidas', data: platosValues, backgroundColor: 'rgba(35, 150, 107, .72)',
                hoverBackgroundColor: '#197b56', borderRadius: 6, borderSkipped: false, maxBarThickness: 34
            }, { indexAxis: 'y', scales: { x: { beginAtZero: true, grid: { color: '#edf0f4' }, border: { display: false }, ticks: { color: '#929bad', font: chartFont } }, y: { grid: { display: false }, border: { display: false }, ticks: { color: '#748094', font: chartFont } } } });

            const atencionesLabels = [
                @foreach ($orden_fecha as $item)
                    @json($item->fechas),
                @endforeach
            ];
            const atencionesValues = [
                @foreach ($orden_fecha as $item)
                    {{ is_numeric($item->cantidad) ? $item->cantidad : 0 }},
                @endforeach
            ];
            const atencionesCanvas = document.getElementById('ChartAtenciones');
            if (atencionesCanvas) {
                createChart('ChartAtenciones', 'line', atencionesLabels, {
                    label: 'Atenciones diarias', data: atencionesValues, borderColor: '#168d91',
                    backgroundColor: makeGradient(atencionesCanvas.getContext('2d'), 'rgba(22, 141, 145, ALPHA)', '.17'),
                    borderWidth: 2.5, pointRadius: 3, pointHoverRadius: 6, pointBackgroundColor: '#fff',
                    pointBorderColor: '#168d91', pointBorderWidth: 2, fill: true, tension: .38
                });
            }
        });
    </script>
@stop
