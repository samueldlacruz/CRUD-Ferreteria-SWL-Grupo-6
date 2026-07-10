<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProveedorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('proveedores')->insert([
            [
                'nombre' => 'Distribuidora del Norte',
                'contacto' => 'Carlos López',
                'telefono' => '555-0101',
                'email' => 'carlos@distnorte.com',
                'direccion' => 'Av. Industrial 123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Constructora del Valle',
                'contacto' => 'María García',
                'telefono' => '555-0102',
                'email' => 'maria@construevalle.com',
                'direccion' => 'Blvd. Construcción 456',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Pinturas y Más',
                'contacto' => 'José Martínez',
                'telefono' => '555-0103',
                'email' => 'jose@pinturasyamas.com',
                'direccion' => 'Calle del Color 789',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
