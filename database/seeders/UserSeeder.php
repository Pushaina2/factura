<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Evita duplicar usuario admin
        User::firstOrCreate(
            ['email' => 'admin@facturas.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin123'),
                'rol' => 'admin',
            ]
        );

        // Evita duplicar usuario lavador
        User::firstOrCreate(
            ['email' => 'lavador@facturas.com'],
            [
                'name' => 'Lavador Usuario',
                'password' => Hash::make('lavador123'),
                'rol' => 'operador',
            ]
        );
    }
}
