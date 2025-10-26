<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat Admin
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.sch.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Membuat Wali Kelas
        User::create([
            'name' => 'Budi Santoso (Wali Kelas)',
            'email' => 'wali.kelas@sekolah.sch.id',
            'password' => Hash::make('password'),
            'role' => 'wali_kelas',
            'class' => 'XII-A'
        ]);

        // Membuat Guru Piket
        User::create([
            'name' => 'Citra Lestari (Guru Piket)',
            'email' => 'guru.piket@sekolah.sch.id',
            'password' => Hash::make('password'),
            'role' => 'guru_piket',
        ]);
    }
}
