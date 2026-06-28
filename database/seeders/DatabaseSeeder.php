<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear el Super Admin
        DB::table('users')->insert([
            'name' => 'Administrador Principal',
            'email' => 'admin@sistema.com',
            'password' => Hash::make('admin123'), // Clave por defecto
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Cargar datos base necesarios (Opcional)
        // Si necesitas que existan categorías o configuración base, agrégalos aquí también.
        $this->call([
            // ConfigSeeder::class, (Si tienes uno para la config de la empresa)
        ]);
    }
}