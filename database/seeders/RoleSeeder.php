<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Crear roles
        $admin = Role::create(['name' => 'Administrador', 'guard_name' => 'web']);
        $vendedor = Role::create(['name' => 'Vendedor', 'guard_name' => 'web']);
        $invitado = Role::create(['name' => 'Invitado', 'guard_name' => 'web']);

        // Asignar todos los permisos al administrador
        $admin->givePermissionTo(Permission::all());

        // Permisos para vendedor
        $vendedorPermisos = [
            'ver-producto',
            'ver-categoria',
            'ver-marca',
            'ver-cliente',
            'crear-venta',
            'ver-venta',
            'crear-cliente'
        ];
        $vendedor->givePermissionTo($vendedorPermisos);

        // Permisos para invitado
        $invitadoPermisos = [
            'ver-producto',
            'ver-categoria',
            'ver-marca'
        ];
        $invitado->givePermissionTo($invitadoPermisos);
    }
}
