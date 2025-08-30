<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@minimarket.com',
            'password' => Hash::make('password')
        ]);
        $admin->assignRole('Administrador');

        $vendedor = User::create([
            'name' => 'Vendedor',
            'email' => 'vendedor@minimarket.com',
            'password' => Hash::make('password')
        ]);
        $vendedor->assignRole('Vendedor');
    }
}
