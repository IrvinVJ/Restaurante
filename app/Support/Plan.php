<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Consulta el plan contratado por esta instalación (config/planes.php).
 */
class Plan
{
    public static function clave(): string
    {
        $clave = config('planes.actual', 'premium');

        // Si el .env tiene un valor inválido, se usa el plan más restrictivo.
        return array_key_exists($clave, config('planes.planes', [])) ? $clave : 'basico';
    }

    public static function datos(): array
    {
        return config('planes.planes.' . self::clave(), []);
    }

    public static function nombre(): string
    {
        return self::datos()['nombre'] ?? ucfirst(self::clave());
    }

    public static function tiene(string $modulo): bool
    {
        return in_array($modulo, self::datos()['modulos'] ?? [], true);
    }

    public static function maxUsuarios(): ?int
    {
        return self::datos()['max_usuarios'] ?? null;
    }

    public static function fechaVencimiento(): ?Carbon
    {
        $vence = config('planes.vence');

        return $vence ? Carbon::parse($vence)->endOfDay() : null;
    }

    /** Vencido = pasó la fecha de vencimiento más los días de gracia. */
    public static function vencido(): bool
    {
        $vence = self::fechaVencimiento();

        return $vence !== null && now()->greaterThan($vence->copy()->addDays(config('planes.dias_gracia', 0)));
    }

    /** Ya pasó la fecha pero todavía está dentro de los días de gracia. */
    public static function enGracia(): bool
    {
        $vence = self::fechaVencimiento();

        return $vence !== null && now()->greaterThan($vence) && !self::vencido();
    }
}
