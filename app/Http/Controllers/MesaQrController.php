<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\mesa;
use BaconQrCode\Renderer\Color\Rgb;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * QR imprimibles de las mesas (para pegar en cada mesa).
 */
class MesaQrController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ver-mesa', ['only' => ['imprimir']]);
        $this->middleware('permission:editar-mesa', ['only' => ['regenerar']]);
    }

    /** /mesas-qr            -> todas las mesas
     *  /mesas-qr?mesa=3      -> solo la mesa 3 */
    public function imprimir()
    {
        $mesas = mesa::orderBy('IdMesa')
            ->when(request('mesa'), fn ($q, $id) => $q->where('IdMesa', (int) $id))
            ->get();

        // Mesas antiguas sin token
        foreach ($mesas->whereNull('QrToken') as $m) {
            $m->regenerarQr();
        }

        $qrs = $mesas->mapWithKeys(fn (mesa $m) => [$m->IdMesa => $this->svg($m->urlQr())]);
        $empresa = Empresa::orderBy('IdEmpresa')->first();

        return view('mesas.qr', compact('mesas', 'qrs', 'empresa'));
    }

    public function regenerar(mesa $mesa)
    {
        $mesa->regenerarQr();

        return redirect()->route('mesas.qr', ['mesa' => $mesa->IdMesa])
            ->with('success', 'Se generó un nuevo QR para la mesa ' . $mesa->IdMesa . '. El QR anterior ya no funciona: imprime y reemplaza el de la mesa.');
    }

    private function svg(string $url): string
    {
        $svg = (new Writer(new ImageRenderer(
            new RendererStyle(260, 1, null, null, Fill::uniformColor(new Rgb(255, 255, 255), new Rgb(17, 24, 39))),
            new SvgImageBackEnd()
        )))->writeString($url);

        // Se quita la primera línea (cabecera xml) para incrustarlo en el HTML
        return trim(substr($svg, strpos($svg, "\n") + 1));
    }
}
