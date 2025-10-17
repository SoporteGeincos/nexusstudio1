<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run()
    {
        $nombres = ['Diseño', 'Ilustración', 'Desarrollo', 'Fotografía', 'Multimedia'];
        foreach ($nombres as $nombre) {
            Categoria::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
