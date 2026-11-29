<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Inventario - VENJAV TECH</title>
    <style>
        /* Estilos base optimizados para DomPDF / PDF Rendering */
        @page {
            margin: 25px 30px;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1E293B;
            font-size: 12px;
            line-height: 1.4;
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

        /* Resumen Informativo / Tarjetas de Métricas */
        .summary-container {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary-card {
            background-color: #FFF7ED;
            border: 1px solid #FFEDD5;
            border-radius: 6px;
            padding: 10px 15px;
            text-align: center;
        }

        .summary-number {
            font-size: 16px;
            font-weight: bold;
            color: #C2410C;
        }

        .summary-label {
            font-size: 9px;
            color: #9A3412;
            text-transform: uppercase;
            font-weight: bold;
        }

        /* Estilos de la Tabla Principal */
        .table-title {
            font-size: 13px;
            font-weight: bold;
            color: #0F172A;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .pdf-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .pdf-table th {
            background-color: #EA580C;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #EA580C;
        }

        .pdf-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #E2E8F0;
            font-size: 11px;
            vertical-align: middle;
        }

        .pdf-table tbody tr:nth-child(even) {
            background-color: #F8FAFC;
        }

        .badge-stock {
            display: inline-block;
            background-color: #FEF3C7;
            color: #92400E;
            font-weight: bold;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
        }

        .price-text {
            font-weight: bold;
            color: #166534;
        }

        /* Visualización de Nivel de Stock (Alternativa CSS a la Gráfica JS) */
        .stock-bar-container {
            width: 100%;
            background-color: #E2E8F0;
            height: 6px;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 3px;
        }

        .stock-bar-fill {
            height: 100%;
            background-color: #EA580C;
            border-radius: 3px;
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
                    <h1 class="report-title">Reporte de Inventario</h1>
                    <p class="meta-date"><strong>Fecha de emisión:</strong> {{ date('d/m/Y h:i A') }}</p>
                    <p class="meta-date"><strong>Sistema:</strong> Restaurant Management System</p>
                </td>
            </tr>
        </table>
    </div>

    <!-- Métricas de Resumen -->
    <table class="summary-container">
        <tr>
            <td style="width: 48%;">
                <div class="summary-card">
                    <div class="summary-number">{{ count($productos) }}</div>
                    <div class="summary-label">Total de Productos Registrados</div>
                </div>
            </td>
            <td style="width: 4%;"></td>
            <td style="width: 48%;">
                <div class="summary-card">
                    <div class="summary-number">
                        S/.
                        {{ number_format($productos->sum(function ($item) {return $item->Stock * $item->PrecioProducto;}),2) }}
                    </div>
                    <div class="summary-label">Valor Total del Inventario</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Tabla Detallada de Inventario -->
    <div class="table-title">Detalle de Inventario y Existencias</div>
    <table class="pdf-table">
        <thead>
            <tr>
                <th style="width: 40%;">Producto</th>
                <th style="width: 25%;">Unidad de Medida</th>
                <th style="width: 15%;" class="text-center">Stock Actual</th>
                <th style="width: 20%;" class="text-right">Precio Unitario</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $item)
                <tr>
                    <td>
                        <strong>{{ $item->NombreProducto }}</strong>
                    </td>
                    <td>{{ $item->unidadMedida->DescripcionUM }}</td>
                    <td class="text-center">
                        <span class="badge-stock">{{ $item->Stock }} u.</span>
                    </td>
                    <td class="text-right price-text">
                        S/. {{ number_format($item->PrecioProducto, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Representación Visual de Stock por Producto (Sustituto compatible de Chart.js para PDF) -->
    <div class="table-title" style="margin-top: 20px;">Nivel Proporcional de Stock por Producto</div>
    <table class="pdf-table">
        <thead>
            <tr>
                <th style="width: 35%;">Producto</th>
                <th style="width: 50%;">Nivel Relativo</th>
                <th style="width: 15%;" class="text-right">Cant.</th>
            </tr>
        </thead>
        <tbody>
            @php
                $maxStock = $productos->max('Stock') > 0 ? $productos->max('Stock') : 1;
            @endphp
            @foreach ($productos as $item)
                @php
                    $percentage = min(100, max(5, ($item->Stock / $maxStock) * 100));
                @endphp
                <tr>
                    <td style="font-size: 10px;">{{ $item->NombreProducto }}</td>
                    <td>
                        <div class="stock-bar-container">
                            <div class="stock-bar-fill" style="width: {{ $percentage }}%;"></div>
                        </div>
                    </td>
                    <td class="text-right" style="font-size: 10px; font-weight: bold;">
                        {{ $item->Stock }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pie de Página -->
    <div class="footer">
        Generado automáticamente por Restaurant Management System | Powered by VENJAV TECH
    </div>

</body>

</html>
