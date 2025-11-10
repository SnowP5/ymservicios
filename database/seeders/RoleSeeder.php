<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::create([
            'name' => 'admin'
        ]);

        $admin->syncPermissions([
            'access dashboard',
            'manage clients',
            'manage servicios',
            'manage gastos',
            'manage conceptos',
            'manage liquidaciones',
            'manage configuraciones'
        ]);

        $user = User::find(1);
        $user->assignRole('admin');

        $gerente = Role::create([
            'name' => 'gerente'
        ]);

        $gerente->syncPermissions([
            'access dashboard',
            'manage clients',
            'manage servicios',
            'manage gastos',
            'manage conceptos',
            'manage liquidaciones',
            'manage configuraciones'
        ]);

        $trabajador = Role::create([
            'name' => 'trabajador'
        ]);

        $trabajador->syncPermissions([
            'access dashboard',
            'manage clients',
            'manage servicios',
            'manage gastos',
            'manage conceptos',
            'manage liquidaciones'
        ]);
    }
}
