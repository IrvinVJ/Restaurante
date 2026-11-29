<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $primaryKey = 'IdEmpresa';
    protected $fillable = [
        'NombreEmpresa',
        'RucEmpresa',
        'DireccionEmpresa',
        'DistritoEmpresa',
        'ProvinciaEmpresa',
        'DepartamentoEmpresa',
        'LogoEmpresa',
    ];
    use HasFactory;
}
