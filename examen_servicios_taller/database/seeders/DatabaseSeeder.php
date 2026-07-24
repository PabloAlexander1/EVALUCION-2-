<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@taller.com',
            'password' => Hash::make('Admin1234!'),
        ]);

        User::create([
            'name' => 'Recepcionista',
            'email' => 'recepcion@taller.com',
            'password' => Hash::make('Recepcion1234!'),
        ]);
    }
}
