<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('productos')->insert([
            [
                'nombre' => 'Martillo',
                'descripcion' => 'Martillo de acero con mango de madera',
                'precio' => 150.00,
                'stock' => 50,
                'categoria_id' => 1,
                'proveedor_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Cemento',
                'descripcion' => 'Cemento Portland 50kg',
                'precio' => 280.00,
                'stock' => 100,
                'categoria_id' => 2,
                'proveedor_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Pintura blanca',
                'descripcion' => 'Pintura vinílica blanca 20L',
                'precio' => 450.00,
                'stock' => 30,
                'categoria_id' => 3,
                'proveedor_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
