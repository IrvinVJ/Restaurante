<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Platos con Mayor Demanda</title>
    <style>
        @page {
            margin: 28px 32px;
        }

        body {
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1E293B;
            margin: 0;
            padding: 0;
        }

        /* Encabezado y Marca */
        .header-container {
            width: 100%;
            margin-bottom: 20px;
            border-bottom: 2px solid #EA580C;
            padding-bottom: 15px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo-cell {
            width: 50%;
            vertical-align: middle;
        }

        .info-cell {
            width: 50%;
            text-align: right;
            vertical-align: middle;
        }

        .logo-img {
            max-width: 210px;
            height: auto;
        }

        .report-title {
            font-size: 18px;
            font-weight: bold;
            color: #EA580C;
            text-transform: uppercase;
            margin: 0 0 5px 0;
            letter-spacing: 0.5px;
        }

        .meta-date {
            font-size: 10px;
            color: #64748B;
            margin: 0;
        }

        /* Tarjetas Resumen */
        .summary-table {
            width: 100%;
            background-color: #FFF7ED;
            border: 1px solid #FED7AA;
            border-left: 4px solid #EA580C;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        .summary-table td {
            padding: 10px 14px;
            vertical-align: middle;
        }

        .summary-label {
            display: block;
            font-size: 9px;
            text-transform: uppercase;
            color: #64748B;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .summary-value {
            font-size: 14px;
            font-weight: bold;
            color: #0F172A;
        }

        .summary-highlight {
            font-size: 14px;
            font-weight: bold;
            color: #EA580C;
        }

        /* Tabla de Ranking */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .data-table thead th {
            background-color: #EA580C;
            color: #FFFFFF;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 9px 10px;
            text-align: left;
            border: 1px solid #EA580C;
        }

        .data-table tbody td {
            padding: 8px 10px;
            font-size: 10.5px;
            border-bottom: 1px solid #E2E8F0;
            border-left: 1px solid #F1F5F9;
            border-right: 1px solid #F1F5F9;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #FAFAFA;
        }

        .text-center {
            text-align: center !important;
        }

        .text-right {
            text-align: right !important;
        }

        .fw-bold {
            font-weight: bold;
        }

        /* Sección de Gráfico de Barras Estilizado (Compatible con DomPDF) */
        .chart-box {
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 12px 15px;
            background-color: #FFFFFF;
            page-break-inside: avoid;
        }

        .chart-title {
            font-size: 11.5px;
            font-weight: bold;
            color: #0F172A;
            text-transform: uppercase;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 6px;
            margin: 0 0 10px 0;
        }

        .bar-table {
            width: 100%;
            border-collapse: collapse;
        }

        .bar-table td {
            padding: 5px 6px;
            font-size: 10px;
            vertical-align: middle;
        }

        .bar-track {
            width: 100%;
            background-color: #F1F5F9;
            height: 12px;
            border-radius: 4px;
            overflow: hidden;
        }

        .bar-fill {
            background-color: #EA580C;
            height: 12px;
            border-radius: 4px;
        }

        /* Pie de Página */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 20px;
            text-align: center;
            border-top: 1px solid #E2E8F0;
            padding-top: 5px;
            font-size: 9px;
            color: #94A3B8;
        }
    </style>
</head>

<body>

    <!-- Header con Logo de la Empresa y Fecha -->
    <div class="header-container">
        <table class="header-table">
            <tr>
                <td class="logo-cell">
                    <img src="{{ public_path('vendor/adminlte/dist/img/restaurant-venjav-logo.png') }}" class="logo-img"
                        alt="VENJAV TECH">
                </td>
                <td class="info-cell">
                    <h1 class="report-title">Reporte de Preferencias y Consumo de Clientes</h1>
                    <p class="meta-date"><strong>Fecha de emisión:</strong> {{ date('d/m/Y h:i A') }}</p>
                    <p class="meta-date"><strong>Sistema:</strong> Restaurant Management System</p>
                </td>
            </tr>
        </table>
    </div>
    <!-- Resumen Ejecutivo -->
    @php
        $totalPlatosRegistrados = count($platos);
        $maxCantidad = 0;
        $platoEstrella = 'Ninguno';

        foreach ($total_platos as $idx => $tp) {
            $cant = (int) $tp->cant_platos_pedidos;
            if ($cant > $maxCantidad) {
                $maxCantidad = $cant;
                $platoEstrella = isset($platos[$idx]) ? $platos[$idx]->NombrePlato : 'N/D';
            }
        }
    @endphp

    <table class="summary-table">
        <tr>
            <td style="width: 34%;">
                <span class="summary-label">Platos Analizados</span>
                <span class="summary-value">{{ $totalPlatosRegistrados }} platillos</span>
            </td>
            <td style="width: 33%; text-align: center;">
                <span class="summary-label">Máxima Demanda</span>
                <span class="summary-value">{{ $maxCantidad }} pedidos</span>
            </td>
            <td style="width: 33%; text-align: right;">
                <span class="summary-label">Plato Estrella</span>
                <span class="summary-highlight">{{ $platoEstrella }}</span>
            </td>
        </tr>
    </table>

    <!-- Tabla Detallada de Ranking -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 10%;" class="text-center">N°</th>
                <th style="width: 60%;">Nombre del Plato</th>
                <th style="width: 30%;" class="text-center">Total Pedidos (Unidades)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($platos as $index => $item)
                @php
                    $cantidadPedidos = isset($total_platos[$index]) ? $total_platos[$index]->cant_platos_pedidos : 0;
                @endphp
                <tr>
                    <td class="text-center fw-bold" style="color: #64748B;">{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $item->NombrePlato }}</td>
                    <td class="text-center">
                        <span style="display: inline-block; background-color: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA; padding: 2px 10px; border-radius: 999px; font-weight: bold;">
                            {{ $cantidadPedidos }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center" style="padding: 18px; color: #64748B;">
                        No existen registros de demanda de platos para mostrar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Gráfico Estadístico de Barras en HTML/CSS (100% Compatible con DomPDF) -->
    @if ($totalPlatosRegistrados > 0 && $maxCantidad > 0)
        <div class="chart-box">
            <h2 class="chart-title">Gráfico Comparativo de Demanda</h2>
            <table class="bar-table">
                @foreach ($platos as $index => $item)
                    @php
                        $cant = isset($total_platos[$index]) ? (int) $total_platos[$index]->cant_platos_pedidos : 0;
                        $porcentaje = min(100, round(($cant / $maxCantidad) * 100, 1));
                    @endphp
                    <tr>
                        <td style="width: 32%; font-weight: bold; color: #334155;">
                            {{ $item->NombrePlato }}
                        </td>
                        <td style="width: 52%;">
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ $porcentaje }}%;"></div>
                            </div>
                        </td>
                        <td style="width: 16%; text-align: right; font-weight: bold; color: #EA580C;">
                            {{ $cant }} unids.
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endif

    <!-- Pie de Página -->
    <div class="footer">
        Generado automáticamente por Restaurant Management System | Powered by VENJAV TECH
    </div>

</body>

</html>
