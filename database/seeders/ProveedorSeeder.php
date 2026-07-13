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
                'nombre_empresa' => 'Distribuidora del Norte',
                'contacto' => 'Carlos López',
                'telefono' => '555-0101',
                'correo' => 'carlos@distnorte.com',
                'direccion' => 'Av. Industrial 123',
            ],
            [
                'nombre_empresa' => 'Constructora del Valle',
                'contacto' => 'María García',
                'telefono' => '555-0102',
                'correo' => 'maria@construevalle.com',
                'direccion' => 'Blvd. Construcción 456',
            ],
            [
                'nombre_empresa' => 'Pinturas y Más',
                'contacto' => 'José Martínez',
                'telefono' => '555-0103',
                'correo' => 'jose@pinturasyamas.com',
                'direccion' => 'Calle del Color 789',
            ],
        ]);
    }
}
