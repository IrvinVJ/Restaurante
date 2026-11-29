<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class detalle_orden extends Model
{
    protected $primaryKey='IdDetalleOrdens';
    protected $fillable =['IdDetalleOrdens', 'Cantidad', 'IdOrdens', 'IdPlato', 'IdMesa', 'CostoTotal', 'EstadoCocina', 'Nota'];
    use HasFactory;

    public function orden()
    {
        return $this->belongsTo(orden::class, 'IdOrdens', 'IdOrdens');
    }

    public function plato()
    {
        return $this->belongsTo(plato::class, 'IdPlato', 'IdPlato');
    }

    /** El cliente solo puede cambiar o quitar platos que la cocina aún no empezó. */
    public function esEditablePorCliente(): bool
    {
        return $this->EstadoCocina === orden::COCINA_PENDIENTE;
    }
}
