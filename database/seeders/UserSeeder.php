<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@dokumen.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Password123!')
            ]
        );

        $admin->assignRole('admin');

        $pemohon = User::firstOrCreate(
            ['email' => 'pemohon@dokumen.com'],
            [
                'name' => 'Pemohon',
                'password' => Hash::make('Password123!')
            ]
        );

        $pemohon->assignRole('pemohon');

        $penilai = User::firstOrCreate(
            ['email' => 'penilai@dokumen.com'],
            [
                'name' => 'Penilai',
                'password' => Hash::make('Password123!')
            ]
        );

        $penilai->assignRole('penilai');
    }
}