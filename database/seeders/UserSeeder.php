<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
            User::updateOrCreate(
        ['email' => 'admin@rupaka.test'],
        [
            'nama' => 'Admin RupaKa',
            'password' => 'password',
            'role' => 'admin',
        ]
    );

    User::updateOrCreate(
        ['email' => 'cust@rupaka.test'],
        [
            'nama' => 'Pelanggan RupaKa',
            'password' => 'password',
            'role' => 'pelanggan',
        ]
    );
    }
}
