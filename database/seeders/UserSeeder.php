<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@simtikum.test',
            'password' => 'admin123',
            'level' => 'admin',
        ]);

        User::create([
            'name' => 'Budi Pengajar',
            'email' => 'budi@simtikum.test',
            'password' => 'budi123',
            'level' => 'pengajar',
        ]);
    }
}
