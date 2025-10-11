<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audifono extends Model
{
    use HasFactory;

    protected $table = 'audifonos';

    protected $fillable = [
        'codigo',
        'oficina_id',           // FK hacia migracion_oficinas
        'audifono_marca_id',
        'audifono_estado_id',
    ];

    // Relación con oficina
    public function oficina()
    {
        return $this->belongsTo(MigracionOficina::class, 'oficina_id');
    }

    // Relación con marca
    public function marca()
    {
        return $this->belongsTo(AudifonoMarca::class, 'audifono_marca_id');
    }

    // Relación con estado
    public function estado()
    {
        return $this->belongsTo(AudifonoEstado::class, 'audifono_estado_id');
    }
}
