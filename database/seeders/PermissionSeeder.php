<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'categoria',
            'caracteristica',
            'cliente',
            'compra',
            'comprobante',
            'documento',
            'marca',
            'persona',
            'presentacion',
            'producto',
            'proveedor',
            'venta',
            'role',
            'user'
        ];

        $actions = ['ver', 'crear', 'editar', 'eliminar'];

        $permissions = [];
        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $permissions[] = "{$action}-{$module}";
            }
        }

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }
    }
}
