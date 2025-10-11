<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AudifonoEstado extends Model
{
    use HasFactory;

    protected $table = 'audifono_estado';

    protected $fillable = [
        'nombre'
    ];

    public function audifonos()
    {
        return $this->hasMany(Audifono::class, 'audifono_estado_id');
    }
}
