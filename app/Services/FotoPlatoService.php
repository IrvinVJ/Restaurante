<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Guarda las fotos de los platos de forma segura y liviana:
 *  - verifica que sea realmente una imagen (no solo por la extensión)
 *  - la vuelve a generar con GD (elimina cualquier código oculto y los datos EXIF/GPS)
 *  - la reduce a máx. 900 px para que la carta cargue rápido en el celular
 *  - usa un nombre aleatorio (nunca el nombre original del archivo)
 */
class FotoPlatoService
{
    private const MAX_LADO = 900;
    private const CARPETA = 'platos';

    public function guardar(UploadedFile $archivo): string
    {
        $info = @getimagesize($archivo->getRealPath());
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            throw ValidationException::withMessages(['FotoPlato' => 'El archivo no es una imagen válida (JPG, PNG o WEBP).']);
        }

        if (!extension_loaded('gd')) {
            // Sin GD se guarda tal cual (ya validado como imagen real).
            return $archivo->storeAs(self::CARPETA, Str::random(32) . '.' . image_type_to_extension($info[2], false), 'public');
        }

        $origen = @imagecreatefromstring(file_get_contents($archivo->getRealPath()));
        if (!$origen) {
            throw ValidationException::withMessages(['FotoPlato' => 'No se pudo leer la imagen.']);
        }

        [$ancho, $alto] = [imagesx($origen), imagesy($origen)];
        $escala = min(1, self::MAX_LADO / max($ancho, $alto));
        $nuevoAncho = (int) round($ancho * $escala);
        $nuevoAlto = (int) round($alto * $escala);

        $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
        imagealphablending($destino, false);
        imagesavealpha($destino, true);
        imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

        $usarWebp = function_exists('imagewebp');
        ob_start();
        $usarWebp ? imagewebp($destino, null, 80) : imagejpeg($destino, null, 82);
        $contenido = ob_get_clean();
        imagedestroy($origen);
        imagedestroy($destino);

        $ruta = self::CARPETA . '/' . Str::random(32) . ($usarWebp ? '.webp' : '.jpg');
        Storage::disk('public')->put($ruta, $contenido);

        return $ruta;
    }

    public function eliminar(?string $ruta): void
    {
        // Solo se borran archivos dentro de la carpeta de fotos de platos.
        if ($ruta && str_starts_with($ruta, self::CARPETA . '/') && !str_contains($ruta, '..')) {
            Storage::disk('public')->delete($ruta);
        }
    }
}
