<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

// El resto de tu código es correcto:
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@library.com'
        ], [
            'name' => 'Admin Library',
            'password' => Hash::make('password'),
            'role' => 'admin', // Usuario Administrador
        ]);

        User::updateOrCreate([
            'email' => 'user@library.com'
        ], [
            'name' => 'User Reader',
            'password' => Hash::make('password'),
            'role' => 'user', // Usuario Lector
        ]);
    }
}