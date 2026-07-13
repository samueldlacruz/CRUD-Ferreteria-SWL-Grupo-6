<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('usuarios')->insert([
            [
                'nombre' => 'Administrador',
                'apellido' => 'Sistema',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'rol' => 'admin',
                'estado' => true,
            ],
        ]);
    }
}
