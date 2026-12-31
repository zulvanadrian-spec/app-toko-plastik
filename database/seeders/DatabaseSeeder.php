<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['username' => 'owner'],
            [
                'name' => 'Pemilik Toko',
                'email' => 'owner@tokoplastik.local',
                'role' => 'owner',
                'password' => \Illuminate\Support\Facades\Hash::make('owner123'),
            ]
        );

        \App\Models\User::updateOrCreate(
            ['username' => 'karyawan'],
            [
                'name' => 'Karyawan',
                'email' => 'karyawan@tokoplastik.local',
                'role' => 'karyawan',
                'password' => \Illuminate\Support\Facades\Hash::make('karyawan123'),
            ]
        );
    }
}
