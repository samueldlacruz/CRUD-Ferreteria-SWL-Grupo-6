<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categorias')->insert([
            ['nombre' => 'Herramientas', 'descripcion' => 'Herramientas manuales y eléctricas'],
            ['nombre' => 'Construcción', 'descripcion' => 'Materiales para construcción y obra'],
            ['nombre' => 'Pintura', 'descripcion' => 'Pinturas, brochas y accesorios'],
        ]);
    }
}
