<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmpresaInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('configurations')->insert([
            'nombre' => 'Empresa',
            'nit' => '900.123.456-7',
            'direccion' => 'Calle Principal #123',
            'telefono' => '(+57) 300 123 4567',
            'correo' => 'info@gmail.com',
            'logo' => 'logos/base.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
