<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class orden extends Model
{
    protected $primaryKey='IdOrdens';
    protected $fillable =['IdOrdens', 'IdMesa', 'IdEstadoOrdens', 'Origen', 'EstadoCocina'];
    protected $casts = [
        'InicioCocinaAt' => 'datetime',
        'ListoAt' => 'datetime',
    ];
    use HasFactory;

    // IdEstadoOrdens (estado del negocio)
    public const ABIERTA = 1;   // "En Proceso"
    public const ATENDIDA = 2;  // "Atendida" (cerrada)

    // EstadoCocina
    public const COCINA_PENDIENTE = 'pendiente';
    public const COCINA_EN_PROCESO = 'en_proceso';
    public const COCINA_LISTO = 'listo';
    public const COCINA_ENTREGADO = 'entregado';

    public function detalleOrdens()
    {
        return $this->hasMany(detalle_orden::class, 'IdOrdens', 'IdOrdens');
    }

    public function mesa()
    {
        return $this->belongsTo(mesa::class, 'IdMesa', 'IdMesa');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'IdUsuario');
    }
}
