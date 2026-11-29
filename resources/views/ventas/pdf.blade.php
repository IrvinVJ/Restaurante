<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas por Fecha</title>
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
            font-size: 13px;
            font-weight: bold;
            color: #0F172A;
        }

        .summary-highlight {
            font-size: 13px;
            font-weight: bold;
            color: #EA580C;
        }

        /* Tabla de Datos */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .data-table thead th {
            background-color: #EA580C;
            color: #FFFFFF;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #EA580C;
        }

        .data-table tbody td {
            padding: 7px 10px;
            font-size: 10px;
            border-bottom: 1px solid #E2E8F0;
            border-left: 1px solid #F1F5F9;
            border-right: 1px solid #F1F5F9;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #FAFAFA;
        }

        .data-table tfoot td {
            background-color: #FFF7ED;
            border-top: 2px solid #EA580C;
            padding: 10px;
            font-weight: bold;
            font-size: 11px;
            color: #0F172A;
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

        /* Gráfico Estadístico en HTML/CSS (Compatible con DomPDF) */
        .chart-box {
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 12px 15px;
            background-color: #FFFFFF;
            page-break-inside: avoid;
        }

        .chart-title {
            font-size: 11px;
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
            font-size: 9.5px;
            vertical-align: middle;
        }

        .bar-track {
            width: 100%;
            background-color: #F1F5F9;
            height: 11px;
            border-radius: 4px;
            overflow: hidden;
        }

        .bar-fill {
            background-color: #EA580C;
            height: 11px;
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
                    <h1 class="report-title">Reporte de Ventas por Fecha</h1>
                    <p class="meta-date"><strong>Fecha de emisión:</strong> {{ date('d/m/Y h:i A') }}</p>
                    <p class="meta-date"><strong>Sistema:</strong> Restaurant Management System</p>
                </td>
            </tr>
        </table>
    </div>

    <!-- Resumen Ejecutivo -->
    @php
        $maxTotalVenta = 0;
        foreach ($total_ventas as $tv) {
            if ((float)$tv->total > $maxTotalVenta) {
                $maxTotalVenta = (float)$tv->total;
            }
        }
    @endphp

    <table class="summary-table">
        <tr>
            <td style="width: 50%;">
                <span class="summary-label">Total Recaudado en el Periodo</span>
                <span class="summary-highlight" style="font-size: 15px;">S/. {{ number_format($total, 2) }}</span>
            </td>
            <td style="width: 50%; text-align: right;">
                <span class="summary-label">Registros Procesados</span>
                <span class="summary-value">{{ count($detalle_o) }} ítems detallados</span>
            </td>
        </tr>
    </table>

    <!-- Tabla Detallada de Ventas -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 18%;">Fecha</th>
                <th style="width: 38%;">Producto</th>
                <th style="width: 12%;" class="text-center">Cant.</th>
                <th style="width: 16%;" class="text-right">P. Unitario</th>
                <th style="width: 16%;" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($detalle_o as $item)
                <tr>
                    <td class="fw-bold">{{ date('d-m-Y', strtotime($item->created_at)) }}</td>
                    <td>{{ $item->NombrePlato }}</td>
                    <td class="text-center">
                        <span style="display: inline-block; background-color: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA; padding: 1px 8px; border-radius: 999px; font-weight: bold;">
                            {{ $item->Cantidad }}
                        </span>
                    </td>
                    <td class="text-right">S/. {{ number_format($item->PrecioPlato, 2) }}</td>
                    <td class="text-right fw-bold">S/. {{ number_format($item->CostoTotal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 18px; color: #64748B;">
                        No se encontraron registros de ventas en las fechas seleccionadas.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right">TOTAL GENERAL ACUMULADO:</td>
                <td class="text-right" style="color: #EA580C; font-size: 12px;">
                    S/. {{ number_format($total, 2) }}
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- Gráfico Estadístico de Barras por Fecha (Compatible con DomPDF) -->
    @if (count($ventas) > 0 && count($total_ventas) > 0)
        <div class="chart-box">
            <h2 class="chart-title">Gráfico de Ventas vs Fechas</h2>
            <table class="bar-table">
                @foreach ($ventas as $index => $item)
                    @php
                        $montoVenta = isset($total_ventas[$index]) ? (float) $total_ventas[$index]->total : 0;
                        $porcentaje = $maxTotalVenta > 0 ? min(100, round(($montoVenta / $maxTotalVenta) * 100, 1)) : 0;
                        $fechaFormateada = date('d-m-Y', strtotime($item->created_at));
                    @endphp
                    <tr>
                        <td style="width: 25%; font-weight: bold; color: #334155;">
                            {{ $fechaFormateada }}
                        </td>
                        <td style="width: 60%;">
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ $porcentaje }}%;"></div>
                            </div>
                        </td>
                        <td style="width: 15%; text-align: right; font-weight: bold; color: #EA580C;">
                            S/. {{ number_format($montoVenta, 2) }}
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
