<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $nombres = [
            'Arquitectura Colonial',
            'Tradiciones Folclóricas',
            'Gastronomía Cruceña',
            'Artesanías Locales',
            'Historia Regional',
            'Patrimonio Natural',
            'Festividades Religiosas',
            'Arte Contemporáneo',
        ];

        foreach ($nombres as $nombre) {
            Categoria::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
