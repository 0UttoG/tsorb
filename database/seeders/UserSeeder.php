<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // <-- Importa el modelo User
use Illuminate\Support\Facades\Hash; // <-- Importa el Hash

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Crear Usuario Administrador
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@ejemplo.com',
            'password' => Hash::make('password123'), // Cambia esto si quieres
            'role' => 'admin',
        ]);

        // 2. Crear Usuario Estándar
        User::create([
            'name' => 'Standard User',
            'email' => 'user@ejemplo.com',
            'password' => Hash::make('password123'), // Cambia esto si quieres
            'role' => 'standard',
        ]);
    }
}