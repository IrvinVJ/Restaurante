<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nota de Venta - {{ $serie ?? ($venta->Serie ?? 'NV001') }}-{{ $venta->Correlativo ?? '' }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1E293B;
            line-height: 1.45;
            padding: 20px 24px;
            background-color: #FFFFFF;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            border-bottom: 2px solid #EA580C;
            padding-bottom: 12px;
        }

        .empresa-cell {
            width: 64%;
            vertical-align: top;
            padding-right: 12px;
        }

        .logo-box {
            margin-bottom: 6px;
        }

        .logo-box img {
            max-height: 55px;
            max-width: 180px;
            object-fit: contain;
        }

        .empresa-nombre {
            font-size: 15px;
            font-weight: bold;
            color: #EA580C;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .empresa-meta {
            font-size: 10px;
            color: #475569;
        }

        .doc-cell {
            width: 36%;
            vertical-align: top;
            text-align: center;
        }

        .doc-box {
            border: 1.5px solid #EA580C;
            border-radius: 6px;
            overflow: hidden;
        }

        .doc-title {
            background-color: #EA580C;
            color: #FFFFFF;
            font-weight: bold;
            font-size: 11px;
            padding: 6px 8px;
            letter-spacing: 0.4px;
        }

        .doc-ruc {
            font-size: 10.5px;
            font-weight: bold;
            color: #1E293B;
            padding: 6px 8px 2px;
        }

        .doc-numero {
            font-size: 12px;
            font-weight: bold;
            color: #C2410C;
            padding: 2px 8px 8px;
        }

        .info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .info-card {
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            background-color: #FFF7ED;
            padding: 10px 12px;
        }

        .info-title {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            color: #C2410C;
            margin-bottom: 6px;
            border-bottom: 1px solid #FED7AA;
            padding-bottom: 3px;
        }

        .info-row {
            margin-bottom: 3px;
            font-size: 10.5px;
        }

        .info-label {
            font-weight: bold;
            color: #334155;
        }

        .detalle-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .detalle-table thead th {
            background-color: #EA580C;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 8px 10px;
            border: 1px solid #EA580C;
        }

        .detalle-table tbody td {
            padding: 7px 10px;
            border-bottom: 1px solid #E2E8F0;
            font-size: 10.5px;
            color: #1E293B;
        }

        .detalle-table tbody tr:nth-child(even) {
            background-color: #F8FAFC;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .totales-wrapper {
            width: 100%;
            margin-top: 8px;
        }

        .totales-table {
            width: 42%;
            margin-left: 58%;
            border-collapse: collapse;
        }

        .totales-table td {
            padding: 6px 10px;
            font-size: 11px;
            border-bottom: 1px solid #E2E8F0;
        }

        .totales-table tr.total-final td {
            background-color: #EA580C;
            color: #FFFFFF;
            font-weight: bold;
            font-size: 12px;
            border: 1px solid #EA580C;
        }

        .footer {
            margin-top: 24px;
            padding-top: 10px;
            border-top: 1px dashed #CBD5E1;
            text-align: center;
            font-size: 9.5px;
            color: #64748B;
        }
    </style>
</head>
<body>
    @php
        $empNombre = $empresa->NombreEmpresa ?? 'RESTAURANTE CORPORATIVO';
        $empRuc = $empresa->RucEmpresa ?? '—';
        $empDireccion = $empresa->DireccionEmpresa ?? '';
        $ubicacionPartes = array_filter([
            $empresa->DistritoEmpresa ?? null,
            $empresa->ProvinciaEmpresa ?? null,
            $empresa->DepartamentoEmpresa ?? null,
        ]);
        $empUbicacion = implode(', ', $ubicacionPartes);

        $rutaLogoFisica = !empty($empresa->LogoEmpresa)
            ? public_path('storage/' . $empresa->LogoEmpresa)
            : null;
        $tieneLogo = $rutaLogoFisica && file_exists($rutaLogoFisica);

        $serieDoc = $serie ?? ($venta->Serie ?? 'NV001');
        $correlativoDoc = $correlativo ?? ($venta->Correlativo ?? '');
        $correlativoFormateado = is_numeric($correlativoDoc)
            ? str_pad((string) $correlativoDoc, 6, '0', STR_PAD_LEFT)
            : $correlativoDoc;

        $totalGeneral = 0;
    @endphp

    <!-- Cabecera Empresa y Documento -->
    <table class="header-table">
        <tr>
            <td class="empresa-cell">
                @if ($tieneLogo)
                    <div class="logo-box">
                        <img src="{{ $rutaLogoFisica }}" alt="Logo {{ $empNombre }}">
                    </div>
                @endif
                <div class="empresa-nombre">{{ $empNombre }}</div>
                @if ($empDireccion)
                    <div class="empresa-meta">{{ $empDireccion }}</div>
                @endif
                @if ($empUbicacion)
                    <div class="empresa-meta">{{ $empUbicacion }}</div>
                @endif
            </td>

            <td class="doc-cell">
                <div class="doc-box">
                    <div class="doc-title">NOTA DE VENTA</div>
                    @if ($empRuc && $empRuc !== '—')
                        <div class="doc-ruc">RUC: {{ $empRuc }}</div>
                    @endif
                    <div class="doc-numero">
                        {{ $serieDoc }}{{ $correlativoFormateado ? '-' . $correlativoFormateado : '' }}
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Datos del Cliente y de la Operación -->
    <table class="info-grid">
        <tr>
            <td style="width: 58%; padding-right: 8px; vertical-align: top;">
                <div class="info-card">
                    <div class="info-title">Datos del Cliente</div>
                    <div class="info-row">
                        <span class="info-label">Cliente:</span> {{ $cliente->NombreCompleto ?? 'Sin Nombre' }}
                    </div>
                    <div class="info-row">
                        <span class="info-label">DNI:</span> {{ $cliente->Dni ?? '00000000' }}
                    </div>
                    <div class="info-row" style="margin-bottom: 0;">
                        <span class="info-label">Teléfono:</span> {{ $cliente->NroTelefono ?? '999-999-999' }}
                    </div>
                </div>
            </td>

            <td style="width: 42%; padding-left: 8px; vertical-align: top;">
                <div class="info-card">
                    <div class="info-title">Datos de la Orden</div>
                    <div class="info-row">
                        <span class="info-label">Fecha:</span>
                        {{ !empty($venta->created_at) ? \Carbon\Carbon::parse($venta->created_at)->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}
                    </div>
                    <div class="info-row">
                        <span class="info-label">N.° Orden:</span>
                        {{ !empty($detalle_v) ? ($detalle_v[0]->IdOrdens ?? '—') : '—' }}
                    </div>
                    <div class="info-row" style="margin-bottom: 0;">
                        <span class="info-label">Documento:</span> Nota de Venta Interna
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Detalle de Ítems -->
    <table class="detalle-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 10%;">Cant.</th>
                <th style="width: 50%;">Descripción / Plato</th>
                <th class="text-right" style="width: 20%;">P. Unit.</th>
                <th class="text-right" style="width: 20%;">Importe</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($detalle_v as $item)
                @php
                    $cantidad = (float) ($item->Cantidad ?? 0);
                    $precioUnit = (float) ($item->PrecioPlato ?? 0);
                    $importe = isset($item->CostoTotal) && (float) $item->CostoTotal > 0
                        ? (float) $item->CostoTotal
                        : ($cantidad * $precioUnit);
                    $totalGeneral += $importe;
                @endphp
                <tr>
                    <td class="text-center">{{ $item->Cantidad }}</td>
                    <td>{{ $item->NombrePlato }}</td>
                    <td class="text-right">S/ {{ number_format($precioUnit, 2) }}</td>
                    <td class="text-right">S/ {{ number_format($importe, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center" style="padding: 16px; color: #64748B;">
                        No hay ítems registrados en esta venta.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Totales -->
    <div class="totales-wrapper">
        <table class="totales-table">
            <tr class="total-final">
                <td>TOTAL A PAGAR</td>
                <td class="text-right">S/ {{ number_format($totalGeneral, 2) }}</td>
            </tr>
        </table>
    </div>

    <!-- Pie de Documento -->
    <div class="footer">
        <div>¡Gracias por su preferencia!</div>
        <div>Documento generado por el sistema de gestión de {{ $empNombre }} — VENJAV TECH</div>
    </div>
</body>
</html>
