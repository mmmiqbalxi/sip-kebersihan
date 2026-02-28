<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // akun
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@sipekel.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'OSIS',
            'email' => 'osis@sipekel.com',
            'password' => bcrypt('password'),
            'role' => 'penilai',
        ]);

        \App\Models\User::create([
            'name' => 'Guru',
            'email' => 'guru@sipekel.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);

        // data kelas
        \App\Models\Kelas::create([
            'nama_kelas' => 'XII RPL 1',
            'wali_kelas' => 'Bpk. Budi',
        ]);

        \App\Models\Kelas::create([
            'nama_kelas' => 'XII RPL 2',
            'wali_kelas' => 'Ibu Siti',
        ]);

        // data kriteria
        \App\Models\Kriteria::create([
            'nama_kriteria' => 'Kebersihan Lantai',
            'bobot' => 25,
            'is_active' => true,
        ]);

        \App\Models\Kriteria::create([
            'nama_kriteria' => 'Kerapihan Meja & Kursi',
            'bobot' => 25,
            'is_active' => true,
        ]);

        \App\Models\Kriteria::create([
            'nama_kriteria' => 'Kebersihan Jendela',
            'bobot' => 25,
            'is_active' => true,
        ]);

        \App\Models\Kriteria::create([
            'nama_kriteria' => 'Kelengkapan Atribut',
            'bobot' => 25,
            'is_active' => true,
        ]);
    }
}
