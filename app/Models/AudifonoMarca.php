<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AudifonoMarca extends Model
{
    use HasFactory;

    protected $table = 'audifono_marca';

    protected $fillable = [
        'nombre',
        'modelo',
        'estado',
        'descripcion'
    ];

    public function audifonos()
    {
        return $this->hasMany(Audifono::class, 'audifono_marca_id');
    }
}
