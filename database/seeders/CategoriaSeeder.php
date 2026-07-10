<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categorias')->insert([
            ['nombre' => 'Herramientas', 'descripcion' => 'Herramientas manuales y eléctricas', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Construcción', 'descripcion' => 'Materiales para construcción y obra', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Pintura', 'descripcion' => 'Pinturas, brochas y accesorios', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
