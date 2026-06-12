<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Users ──────────────────────────────────────────────
        $admin = User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@simpus.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $petugas = User::create([
            'name'     => 'Petugas Perpustakaan',
            'email'    => 'petugas@simpus.id',
            'password' => Hash::make('password'),
            'role'     => 'petugas',
        ]);

        // ── Kategori ───────────────────────────────────────────
        $kategoris = Kategori::insert([
            ['nama' => 'Pemrograman',      'deskripsi' => 'Buku tentang bahasa pemrograman dan pengembangan perangkat lunak', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Jaringan Komputer', 'deskripsi' => 'Buku tentang jaringan, protokol, dan keamanan siber', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Basis Data',        'deskripsi' => 'Buku tentang manajemen dan desain basis data', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Kecerdasan Buatan', 'deskripsi' => 'Buku tentang AI, machine learning, dan deep learning', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Matematika',        'deskripsi' => 'Buku matematika dasar hingga lanjut untuk ilmu komputer', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $katIds = Kategori::pluck('id', 'nama');

        // ── Buku ───────────────────────────────────────────────
        $bukus = [
            ['kategori_id' => $katIds['Pemrograman'],      'judul' => 'Laravel: Up & Running',         'pengarang' => 'Matt Stauffer',        'isbn' => '978-1492041214', 'tahun_terbit' => 2023, 'stok' => 3, 'stok_tersedia' => 3],
            ['kategori_id' => $katIds['Pemrograman'],      'judul' => 'Clean Code',                    'pengarang' => 'Robert C. Martin',     'isbn' => '978-0132350884', 'tahun_terbit' => 2008, 'stok' => 2, 'stok_tersedia' => 2],
            ['kategori_id' => $katIds['Pemrograman'],      'judul' => 'PHP 8 Objects, Patterns, Practice', 'pengarang' => 'Matt Zandstra',   'isbn' => '978-1484267974', 'tahun_terbit' => 2021, 'stok' => 2, 'stok_tersedia' => 2],
            ['kategori_id' => $katIds['Basis Data'],       'judul' => 'Database Design for Mere Mortals', 'pengarang' => 'Michael Hernandez', 'isbn' => '978-0136788041', 'tahun_terbit' => 2020, 'stok' => 2, 'stok_tersedia' => 2],
            ['kategori_id' => $katIds['Basis Data'],       'judul' => 'Learning MySQL',                 'pengarang' => 'Seyed Tahaghoghi',    'isbn' => '978-0596008642', 'tahun_terbit' => 2007, 'stok' => 3, 'stok_tersedia' => 3],
            ['kategori_id' => $katIds['Jaringan Komputer'],'judul' => 'Computer Networks',             'pengarang' => 'Andrew Tanenbaum',    'isbn' => '978-0132126953', 'tahun_terbit' => 2010, 'stok' => 2, 'stok_tersedia' => 2],
            ['kategori_id' => $katIds['Kecerdasan Buatan'],'judul' => 'Hands-On Machine Learning',    'pengarang' => 'Aurélien Géron',       'isbn' => '978-1492032649', 'tahun_terbit' => 2022, 'stok' => 2, 'stok_tersedia' => 1],
            ['kategori_id' => $katIds['Matematika'],       'judul' => 'Discrete Mathematics',          'pengarang' => 'Kenneth Rosen',        'isbn' => '978-0073383095', 'tahun_terbit' => 2018, 'stok' => 3, 'stok_tersedia' => 3],
        ];

        foreach ($bukus as $buku) {
            Buku::create(array_merge($buku, ['created_at' => now(), 'updated_at' => now()]));
        }

        // ── Anggota ────────────────────────────────────────────
        $anggotas = [
            ['nim' => 'H1A021001', 'nama' => 'Andi Prasetyo',     'prodi' => 'Informatika', 'no_hp' => '081234567890', 'aktif' => true],
            ['nim' => 'H1A021002', 'nama' => 'Budi Santoso',      'prodi' => 'Informatika', 'no_hp' => '082345678901', 'aktif' => true],
            ['nim' => 'H1A021003', 'nama' => 'Citra Dewi',        'prodi' => 'Informatika', 'no_hp' => '083456789012', 'aktif' => true],
            ['nim' => 'H1A021004', 'nama' => 'Dian Pertiwi',      'prodi' => 'Informatika', 'no_hp' => '084567890123', 'aktif' => true],
            ['nim' => 'H1A021005', 'nama' => 'Eko Nugroho',       'prodi' => 'Informatika', 'no_hp' => '085678901234', 'aktif' => true],
            ['nim' => 'H1A020010', 'nama' => 'Fitri Anggraini',   'prodi' => 'Informatika', 'no_hp' => '086789012345', 'aktif' => false],
        ];

        foreach ($anggotas as $a) {
            Anggota::create(array_merge($a, ['created_at' => now(), 'updated_at' => now()]));
        }

        // ── Peminjaman Contoh ──────────────────────────────────
        // Pinjaman aktif normal
        Peminjaman::create([
            'anggota_id'              => 1,
            'buku_id'                 => 1,
            'tanggal_pinjam'          => Carbon::today()->subDays(3),
            'tanggal_kembali_rencana' => Carbon::today()->addDays(4),
            'status'                  => 'dipinjam',
        ]);

        // Pinjaman terlambat (sudah lewat batas)
        Peminjaman::create([
            'anggota_id'              => 2,
            'buku_id'                 => 7,
            'tanggal_pinjam'          => Carbon::today()->subDays(10),
            'tanggal_kembali_rencana' => Carbon::today()->subDays(3),
            'status'                  => 'terlambat',
            'denda'                   => 3000, // 3 hari × Rp1.000
        ]);

        // Update stok buku yang dipinjam
        Buku::find(7)->decrement('stok_tersedia');

        // Pinjaman yang sudah dikembalikan
        Peminjaman::create([
            'anggota_id'              => 3,
            'buku_id'                 => 4,
            'tanggal_pinjam'          => Carbon::today()->subDays(14),
            'tanggal_kembali_rencana' => Carbon::today()->subDays(7),
            'tanggal_kembali_aktual'  => Carbon::today()->subDays(8),
            'denda'                   => 0,
            'status'                  => 'dikembalikan',
        ]);
    }
}
