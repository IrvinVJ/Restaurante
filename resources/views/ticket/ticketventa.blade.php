<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket de Venta - {{ $venta->Serie ?? '' }}-{{ $venta->Correlativo ?? '' }}</title>
    <link rel="stylesheet" href="{{ asset('css/imprimirBoleto9cm.css') }}">
    <style>
        body.ticket-body {
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
            color: #1E293B;
            background: #FFFFFF;
            margin: 0;
            padding: 6px;
        }

        .ticket-header-brand {
            text-align: center;
            border-bottom: 2px solid #EA580C;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }

        .ticket-logo {
            max-height: 52px;
            max-width: 170px;
            object-fit: contain;
            margin-bottom: 4px;
        }

        .ticket-empresa-nombre {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            color: #EA580C;
            letter-spacing: 0.3px;
        }

        .ticket-empresa-dato {
            margin: 2px 0 0;
            font-size: 12px;
            color: #475569;
        }

        .ticket-doc-badge {
            display: inline-block;
            margin-top: 6px;
            padding: 3px 10px;
            background-color: #FFF7ED;
            border: 1px solid #EA580C;
            color: #C2410C;
            border-radius: 4px;
            font-weight: 700;
            font-size: 13px;
        }

        .ticket-serie {
            margin-top: 4px;
            font-size: 14px;
            font-weight: 700;
            color: #0F172A;
        }

        .ticket-fecha {
            margin-top: 2px;
            font-size: 12px;
            color: #475569;
        }

        .ticket-cliente {
            font-size: 12.5px;
            margin: 6px 0;
            line-height: 1.45;
        }

        .ticket-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 12px;
        }

        .ticket-table thead th {
            background-color: #EA580C;
            color: #FFFFFF;
            padding: 5px 4px;
            font-size: 11px;
            text-transform: uppercase;
        }

        .ticket-table tbody td {
            padding: 5px 4px;
            border-bottom: 1px dashed #CBD5E1;
            vertical-align: top;
        }

        .ticket-total-destacado {
            margin-top: 6px;
            padding: 5px 6px;
            background-color: #FFF7ED;
            border-left: 3px solid #EA580C;
            font-weight: 700;
            color: #0F172A;
        }

        .ticket-footer {
            text-align: center;
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px dashed #CBD5E1;
            font-size: 11.5px;
            color: #475569;
        }

        @media print {
            body.ticket-body {
                padding: 0;
            }
        }
    </style>
    <script type="text/javascript">
        function imprimir() {
            window.print();
        }
    </script>
</head>

<body class="ticket-body" onload="imprimir();">
    @php
        $emp = is_iterable($empresa) ? collect($empresa)->first() : $empresa;
        $nombreEmpresa = $emp->NombreEmpresa ?? '--------------------';
        $rucEmpresa = $emp->RucEmpresa ?? '-----------';
        $direccionPartes = array_filter([
            $emp->DireccionEmpresa ?? '--------------------',
            $emp->DistritoEmpresa ?? '--------------------',
            $emp->ProvinciaEmpresa ?? '--------------------',
            $emp->DepartamentoEmpresa ?? null,
        ]);
        $direccionCompleta = implode(', ', $direccionPartes);
        $logoUrl = !empty($emp->LogoEmpresa) ? asset('storage/' . $emp->LogoEmpresa) : null;

        $tipoDocTexto = match ((int) ($venta->IdTipoDocumento ?? 1)) {
            1 => 'TICKET DE VENTA',
            2 => 'NOTA DE VENTA',
            default => 'COMPROBANTE ELECTRÓNICO',
        };
    @endphp

    <div class="ticket" id="ticket">
        <div class="ticket-header-brand">
            @if ($logoUrl)
                <div>
                    <img src="{{ $logoUrl }}" alt="Logo {{ $nombreEmpresa }}" class="ticket-logo">
                </div>
            @endif

            <h3 class="ticket-empresa-nombre">{{ $nombreEmpresa }}</h3>
            @if ($rucEmpresa)
                <p class="ticket-empresa-dato"><strong>RUC:</strong> {{ $rucEmpresa }}</p>
            @endif
            @if ($direccionCompleta)
                <p class="ticket-empresa-dato">{{ $direccionCompleta }}</p>
            @endif

            <div class="ticket-doc-badge">{{ $tipoDocTexto }}</div>
            <div class="ticket-serie">{{ $venta->Serie }} - {{ $venta->Correlativo }}</div>
            <div class="ticket-fecha">Fecha de Emisión: {{ $venta->created_at }}</div>
        </div>

        <!--
        <div class="lineas">------------------------------------------------------------------------</div>
        -->

        <div class="ticket-cliente">
            <span class="etiq">Razón Social</span> : <span>{{ $cliente->NombreCompleto }}</span>

            @if (($venta->IdTipoDocumento ?? null) == 1)
                <br><span class="etiq">DNI</span> : <span>{{ $cliente->Dni }}</span>
                <br><span class="etiq">Teléfono</span> : <span>{{ $cliente->NroTelefono }}</span>
            @endif

            @if (($venta->IdTipoDocumento ?? null) == 2)
                <br><span class="etiq">RUC</span> : <span>{{ $cliente->Dni }}</span>
                <br><span class="etiq">Teléfono</span> : <span>{{ $cliente->NroTelefono }}</span>
            @endif

            @if (($venta->IdTipoDocumento ?? null) == 3)
                <br><span class="etiq">Teléfono</span> : <span>{{ $cliente->NroTelefono }}</span>
            @endif
        </div>

        <table class="ticket-table">
            <thead>
                <tr>
                    <th style="text-align: left;">DESCRIPCIÓN</th>
                    <th style="text-align: center;">CANT</th>
                    <th style="text-align: center;">P. UNIT</th>
                    <th style="text-align: center;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $total = 0;
                @endphp
                @foreach ($detalle_v as $de)
                    @php
                        $total += $de->CostoTotal;
                    @endphp
                    <tr>
                        <td>{{ $de->NombrePlato }}</td>
                        <td style="text-align: center;">{{ $de->Cantidad }}</td>
                        <td style="text-align: center;">{{ number_format($de->PrecioPlato, 1) }}</td>
                        <td style="text-align: center;">{{ number_format($de->CostoTotal, 1) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!--
        <div class="lineas">-------------------------------------------------------------------------</div>
        -->
        <div class="montos">
            @if (($venta->IdTipoDocumento ?? null) != 3)
                <span class="etiq2">DESCUENTO</span><span class="puntos">: S/</span><span class="moneda">0.00</span>
                @php
                    $igv = $total * 0.18;
                    $Subtotal = $total - $igv;
                @endphp
                <br><span class="etiq2">OP. GRAVADA</span><span class="puntos">: S/</span><span
                    class="moneda">{{ number_format($Subtotal, 2) }}</span>
                <br><span class="etiq2">I.G.V. 18%</span><span class="puntos">: S/</span><span
                    class="moneda">{{ number_format($igv, 2) }}</span>
                <br>
                <!--
                <div class="lineas">-----------------------------------------------------------------------</div>
                -->
            @endif
        </div>

        <div class="ticket-total-destacado">
            <span class="etiq2">TOTAL</span><span class="puntos">: S/</span><span
                class="moneda">{{ number_format($total, 1) }}</span>
        </div>

        <div class="ticket-footer">
            @if (($venta->IdTipoDocumento ?? null) == 1)
                <div>Representación impresa del Ticket de Venta.</div>
            @elseif (($venta->IdTipoDocumento ?? null) == 2)
                <div>Representación impresa de la Nota de Venta.</div>
            @endif

            @if (($venta->IdTipoDocumento ?? null) != 3)
                <div style="margin-top: 4px;">
                    Podrá ser consultada en<br>
                    https://ww1.sunat.gob.pe/ol-ti-itconsultaunificadalibre/consultaUnificadaLibre/consulta
                </div>
            @endif

            <div style="margin-top: 6px;">Fecha de Emisión: {{ date('d-m-Y', strtotime($venta->created_at)) }}</div>
            <div style="margin-top: 8px; font-weight: 700; color: #EA580C;">GRACIAS POR SU COMPRA</div>
        </div>
    </div>

    <script src="./impresora.js"></script>
</body>

</html>
