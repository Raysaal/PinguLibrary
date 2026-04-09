<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Kategori
        $fiksi = \App\Models\KategoriBuku::updateOrCreate(['nama_kategori' => 'Fiksi']);
        $nonfiksi = \App\Models\KategoriBuku::updateOrCreate(['nama_kategori' => 'Non-Fiksi']);
        $sejarah = \App\Models\KategoriBuku::updateOrCreate(['nama_kategori' => 'Sejarah']);

        // Admin
        \App\Models\Admin::updateOrCreate(
            ['email' => 'caca@admin.com'],
            [
                'nama' => 'Caca Admin',
                'username' => 'admin_caca',
                'role' => 'admin',
                'password' => \Illuminate\Support\Facades\Hash::make('caca123'),
            ]
        );

        // Siswa
        \App\Models\Siswa::updateOrCreate(
            ['nis' => '1.23.456'],
            [
                'nama_siswa' => 'Caca Siswa',
                'kelas' => 'XII',
                'jurusan' => 'RPL',
                'password' => \Illuminate\Support\Facades\Hash::make('caca123'),
            ]
        );

        // Contoh Buku
        \App\Models\Buku::updateOrCreate(
            ['isbn' => '978-602-03-3160-7'],
            [
                'judul_buku' => 'Laskar Pelangi',
                'id_kategori' => $fiksi->id_kategori,
                'pengarang' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'stok' => 10,
                'deskripsi' => 'Kisah persahabatan anak-anak di Belitung.',
            ]
        );
    }
}
