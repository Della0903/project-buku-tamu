<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::create([
            'nama'      => 'Administrator',
            'email'     => 'admin@gmail.com',
            'role'      => 'Admin',
            'password'  => Hash::make('123123123'),
            'status'    => 'Aktif',
        ]);
        User::create([
            'nama'      => 'Petugas Buku Tamu',
            'email'     => 'petugas@gmail.com',
            'role'      => 'Petugas',
            'password'  => Hash::make('123123123'),
            'status'    => 'Aktif',
        ]);
    }
}
