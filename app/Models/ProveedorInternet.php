<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProveedorInternet extends Model
{
    use HasFactory;

    protected $table = 'proveedores_internets';

    protected $fillable = [
        'nombre',
        'contacto',
        'celular',
        'correo',
    ];
}
