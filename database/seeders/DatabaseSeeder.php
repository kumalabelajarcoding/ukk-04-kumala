<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'       => 'Administrator',
            'email'      => 'admin@perpus.com',
            'password'   => Hash::make('admin123'),
            'role'       => 'admin',
            'no_anggota' => 'ADM-0001',
            'status'     => 'aktif',
        ]);

        // Sample Siswa
        User::create([
            'name'       => 'Budi Santoso',
            'email'      => 'budi@siswa.com',
            'password'   => Hash::make('siswa123'),
            'role'       => 'siswa',
            'no_anggota' => 'SIS-0001',
            'kelas'      => 'XII RPL 1',
            'no_hp'      => '081234567890',
            'status'     => 'aktif',
        ]);

        // Sample Books
        $books = [
            ['kode_buku' => 'BK-001', 'judul' => 'Pemrograman Web dengan PHP', 'pengarang' => 'Budi Raharjo', 'penerbit' => 'Informatika', 'tahun_terbit' => 2022, 'kategori' => 'Teknologi', 'stok' => 5, 'stok_tersedia' => 5, 'deskripsi' => 'Buku lengkap tentang pemrograman web menggunakan PHP.'],
            ['kode_buku' => 'BK-002', 'judul' => 'Algoritma dan Pemrograman', 'pengarang' => 'Rinaldi Munir', 'penerbit' => 'Informatika', 'tahun_terbit' => 2021, 'kategori' => 'Teknologi', 'stok' => 3, 'stok_tersedia' => 3, 'deskripsi' => 'Buku teks algoritma dan pemrograman dasar.'],
            ['kode_buku' => 'BK-003', 'judul' => 'Basis Data', 'pengarang' => 'Fathansyah', 'penerbit' => 'Informatika', 'tahun_terbit' => 2020, 'kategori' => 'Teknologi', 'stok' => 4, 'stok_tersedia' => 4, 'deskripsi' => 'Konsep dan implementasi basis data.'],
            ['kode_buku' => 'BK-004', 'judul' => 'Matematika Diskrit', 'pengarang' => 'Kenneth Rosen', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2021, 'kategori' => 'Matematika', 'stok' => 6, 'stok_tersedia' => 6, 'deskripsi' => 'Pengantar matematika diskrit untuk ilmu komputer.'],
            ['kode_buku' => 'BK-005', 'judul' => 'Jaringan Komputer', 'pengarang' => 'Andrew Tanenbaum', 'penerbit' => 'Prenhallindo', 'tahun_terbit' => 2022, 'kategori' => 'Jaringan', 'stok' => 2, 'stok_tersedia' => 2, 'deskripsi' => 'Konsep dasar jaringan komputer modern.'],
            ['kode_buku' => 'BK-006', 'judul' => 'Sistem Operasi', 'pengarang' => 'Silberschatz', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2020, 'kategori' => 'Teknologi', 'stok' => 3, 'stok_tersedia' => 3, 'deskripsi' => 'Konsep sistem operasi modern.'],
            ['kode_buku' => 'BK-007', 'judul' => 'Kecerdasan Buatan', 'pengarang' => 'Stuart Russell', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2023, 'kategori' => 'AI', 'stok' => 4, 'stok_tersedia' => 4, 'deskripsi' => 'Pengantar kecerdasan buatan dan machine learning.'],
            ['kode_buku' => 'BK-008', 'judul' => 'Laravel untuk Pemula', 'pengarang' => 'Reza Fauzi', 'penerbit' => 'Elex Media', 'tahun_terbit' => 2023, 'kategori' => 'Teknologi', 'stok' => 5, 'stok_tersedia' => 5, 'deskripsi' => 'Panduan belajar framework Laravel dari dasar.'],
        ];

        foreach ($books as $book) {
            Buku::create($book);
        }
    }
}
