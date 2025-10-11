<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProveedorTelefonia extends Model
{
    use HasFactory;

    protected $table = 'proveedores_telefonias';

    protected $fillable = [
        'nombre',
        'contacto',
        'celular',
        'telefono',
        'celulares_alternos',
        'correo',
        'correos_alternos',
    ];
}
