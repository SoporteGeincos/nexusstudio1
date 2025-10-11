<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // <- esto es obligatorio

class PrefijoOperador extends Model
{
    use HasFactory;

    protected $table = 'prefijos_operadores';

    protected $fillable = [
        'operador_id',
        'prefijo',
        'ejemplo',
    ];

    public function operador()
    {
        return $this->belongsTo(ProveedorTelefonia::class, 'operador_id');
    }
}
