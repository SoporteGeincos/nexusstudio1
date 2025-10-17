<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trabajo extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descripcion',
        'imagen_path',
        'precio',
        'disponible',
        'archivo_path',
        'categoria_id',
    ];

    public function comentarios()
    {
        return $this->hasMany(Comentario::class);
    }

    public function averageRating()
    {
        return $this->comentarios()->avg('valoracion');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}
