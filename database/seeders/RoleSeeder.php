<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name'        => 'Administrador',
                'slug'        => 'admin',
                'description' => 'Acceso total al sistema',
                'permissions' => null,
                'active'      => true,
            ],
            [
                'name'        => 'Cajero',
                'slug'        => 'cajero',
                'description' => 'Gestión de órdenes y caja',
                'permissions' => ['pos', 'orders', 'invoices'],
                'active'      => true,
            ],
            [
                'name'        => 'Mesero',
                'slug'        => 'mesero',
                'description' => 'Toma de órdenes en mesa',
                'permissions' => ['pos', 'orders'],
                'active'      => true,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
