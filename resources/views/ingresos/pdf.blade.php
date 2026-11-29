<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Compras por Fecha</title>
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
            margin-bottom: 18px;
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

        .summary-total {
            font-size: 16px;
            font-weight: bold;
            color: #EA580C;
        }

        /* Tabla Principal de Datos */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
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

        .data-table tfoot th {
            background-color: #FFF7ED;
            color: #0F172A;
            font-size: 11.5px;
            font-weight: bold;
            padding: 10px;
            border-top: 2px solid #EA580C;
            border-bottom: 2px solid #EA580C;
        }

        .total-final {
            color: #EA580C !important;
            font-size: 13px !important;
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

        /* Gráfico Nativo en HTML/CSS (100% compatible con DomPDF) */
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
            padding: 4px 6px;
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

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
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
                    <h1 class="report-title">Reporte de Compras e Ingresos</h1>
                    <p class="meta-date"><strong>Fecha de emisión:</strong> {{ date('d/m/Y h:i A') }}</p>
                    <p class="meta-date"><strong>Sistema:</strong> Restaurant Management System</p>
                </td>
            </tr>
        </table>
    </div>

    <!-- Resumen Ejecutivo -->
    <table class="summary-table">
        <tr>
            <td style="width: 33%;">
                <span class="summary-label">Ítems Registrados</span>
                <span class="summary-value">{{ count($detalle_i) }} productos</span>
            </td>
            <td style="width: 33%; text-align: center;">
                <span class="summary-label">Fechas Evaluadas</span>
                <span class="summary-value">{{ count($ingresos) }} ingresos</span>
            </td>
            <td style="width: 34%; text-align: right;">
                <span class="summary-label">Inversión Total Acumulada</span>
                <span class="summary-total">S/. {{ number_format($total, 2) }}</span>
            </td>
        </tr>
    </table>

    <!-- Tabla de Detalles de Compras -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 16%;">Fecha Compra</th>
                <th style="width: 38%;">Producto</th>
                <th class="text-center" style="width: 12%;">Cantidad</th>
                <th class="text-right" style="width: 17%;">Costo Unitario</th>
                <th class="text-right" style="width: 17%;">Sub Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($detalle_i as $item)
                <tr>
                    <td>{{ date('d-m-Y', strtotime($item->created_at)) }}</td>
                    <td class="fw-bold">{{ $item->NombreProducto }}</td>
                    <td class="text-center">{{ $item->Cantidad }}</td>
                    <td class="text-right">S/. {{ number_format($item->CostoUnitario, 2) }}</td>
                    <td class="text-right fw-bold">S/. {{ number_format($item->CostoTotal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 18px; color: #64748B;">
                        No existen registros de compras para mostrar en este reporte.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-right">TOTAL GENERAL DE COMPRAS:</th>
                <th class="text-right total-final">S/. {{ number_format($total, 2) }}</th>
            </tr>
        </tfoot>
    </table>

    <!-- Resumen Gráfico de Compras por Fecha (Compatible con PDF) -->
    @if (count($ingresos) > 0 && count($total_ing) > 0)
        @php
            $maxMonto = collect($total_ing)->max('total') ?: 1;
        @endphp
        <div class="chart-box">
            <h2 class="chart-title">Distribución de Compras por Fecha (S/.)</h2>
            <table class="bar-table">
                @foreach ($ingresos as $index => $ing)
                    @php
                        $montoDia = isset($total_ing[$index]) ? (float) $total_ing[$index]->total : 0;
                        $porcentaje = min(100, round(($montoDia / $maxMonto) * 100, 1));
                    @endphp
                    <tr>
                        <td style="width: 16%; font-weight: bold; color: #334155;">
                            {{ date('d-m-Y', strtotime($ing->created_at)) }}
                        </td>
                        <td style="width: 66%;">
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ $porcentaje }}%;"></div>
                            </div>
                        </td>
                        <td style="width: 18%; text-align: right; font-weight: bold; color: #EA580C;">
                            S/. {{ number_format($montoDia, 2) }}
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
