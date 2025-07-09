<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cliente::create([
            'nombre' => 'Juan Pérez',
            'nit' => '123456789',
            'direccion' => 'Carrera 10 #20-30',
            'telefono' => '3001234567',
        ]);

        Cliente::create([
            'nombre' => 'Ana Torres',
            'nit' => '987654321',
            'direccion' => 'Calle 45 #67-89',
            'telefono' => '3109876543',
        ]);
    }
}
