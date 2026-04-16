<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $petugas = User::query()->create([
            'name' => 'Petugas',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        $peminjam = User::query()->create([
            'name' => 'Peminjam Demo',
            'email' => 'peminjam@example.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam',
        ]);

        $katElektronik = Kategori::query()->create([
            'nama' => 'Elektronik',
            'slug' => 'elektronik',
            'deskripsi' => 'Alat elektronik dan multimedia',
        ]);

        $katAlat = Kategori::query()->create([
            'nama' => 'Perkakas',
            'slug' => 'perkakas',
            'deskripsi' => 'Perkakas praktikum',
        ]);

        Alat::query()->create([
            'kategori_id' => $katElektronik->id,
            'nama' => 'Proyektor LCD',
            'kode' => 'ELK-PJT-001',
            'stok' => 5,
            'kondisi' => 'baik',
            'deskripsi' => 'Proyektor untuk presentasi.',
        ]);

        Alat::query()->create([
            'kategori_id' => $katElektronik->id,
            'nama' => 'Speaker portable',
            'kode' => 'ELK-SPK-002',
            'stok' => 8,
            'kondisi' => 'baik',
            'deskripsi' => null,
        ]);

        Alat::query()->create([
            'kategori_id' => $katAlat->id,
            'nama' => 'Set obeng',
            'kode' => 'PKK-OBD-001',
            'stok' => 12,
            'kondisi' => 'baik',
            'deskripsi' => 'Set lengkap berbagai ukuran.',
        ]);

        unset($admin, $petugas, $peminjam);
    }
}
