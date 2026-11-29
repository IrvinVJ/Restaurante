@extends('adminlte::page')

@section('title', 'QR de mesas')

@section('content_header')
@stop

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center py-3 no-print">
        <div>
            <h3 class="font-weight-bold mb-0"><i class="fas fa-qrcode"></i> Códigos QR de mesas</h3>
            <small class="text-muted">Imprime y pega cada QR en su mesa. El cliente lo escanea y hace su pedido desde el celular.</small>
        </div>
        <div class="mt-2 mt-md-0">
            @if (request('mesa'))
                <a href="{{ route('mesas.qr') }}" class="btn btn-outline-secondary"><i class="fas fa-th"></i> Ver todas</a>
            @endif
            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Imprimir</button>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success no-print">{{ session('success') }}</div>
    @endif

    <div class="hoja-qr">
        @foreach ($mesas as $m)
            <div class="tarjeta-qr">
                @if ($empresa)
                    <div class="emp">{{ $empresa->NombreEmpresa }}</div>
                @endif
                <div class="num">MESA {{ $m->IdMesa }}</div>
                <div class="qr">{!! $qrs[$m->IdMesa] !!}</div>
                <div class="txt"><i class="fas fa-mobile-alt"></i> Escanea, mira la carta y pide desde tu celular</div>
                <div class="no-print mt-2 d-flex justify-content-center" style="gap:6px">
                    <a href="{{ $m->urlQr() }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-info">Probar</a>
                    @can('editar-mesa')
                        <form method="POST" action="{{ route('mesas.qr.regenerar', $m->IdMesa) }}"
                              onsubmit="return confirm('¿Generar un QR nuevo para la mesa {{ $m->IdMesa }}? El QR impreso actual dejará de funcionar.')">
                            @csrf
                            <button class="btn btn-xs btn-outline-danger">Regenerar</button>
                        </form>
                    @endcan
                </div>
            </div>
        @endforeach
    </div>
@stop

@section('css')
    <style>
        .hoja-qr { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 16px; }
        .tarjeta-qr { background: #fff; border: 2px dashed #d1d5db; border-radius: 14px; padding: 16px; text-align: center; break-inside: avoid; page-break-inside: avoid; }
        .tarjeta-qr .emp { font-weight: 700; color: #6b7280; font-size: .9rem; }
        .tarjeta-qr .num { font-size: 1.6rem; font-weight: 900; letter-spacing: .05em; margin: 4px 0 8px; }
        .tarjeta-qr .qr svg { width: 100%; max-width: 200px; height: auto; }
        .tarjeta-qr .txt { font-size: .85rem; color: #374151; margin-top: 6px; }
        @media print {
            .no-print, .main-header, .main-sidebar, .main-footer { display: none !important; }
            .content-wrapper { margin: 0 !important; background: #fff !important; }
            .hoja-qr { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
@stop
