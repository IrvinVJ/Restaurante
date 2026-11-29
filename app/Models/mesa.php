<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class mesa extends Model
{
    protected $primaryKey='IdMesa';
    protected $fillable =['IdMesa', 'IdEstadoMesas'];
    protected $hidden = ['QrToken'];
    use HasFactory;

    public const LIBRE = 1;
    public const OCUPADA = 2;

    protected static function booted(): void
    {
        // Toda mesa nueva recibe su token para el QR.
        static::creating(function (mesa $mesa) {
            if (empty($mesa->QrToken)) {
                $mesa->QrToken = Str::random(40);
            }
        });
    }

    /** Invalida el QR impreso anterior (por ejemplo, si alguien lo fotografió y hace pedidos falsos). */
    public function regenerarQr(): void
    {
        $this->QrToken = Str::random(40);
        $this->save();
    }

    public function urlQr(): string
    {
        return route('qr.carta', $this->QrToken);
    }
}
