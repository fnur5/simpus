# SIMPus — Sistem Informasi Perpustakaan Mini

Aplikasi web untuk memudahkan petugas perpustakaan program studi mengelola sirkulasi buku, anggota, peminjaman, dan pengembalian secara digital.

## Stack Teknologi

- **Framework:** Laravel 13
- **Frontend Reaktif:** Livewire 4
- **Styling:** Tailwind CSS (via CDN / Vite)
- **PHP:** 8.3/8.4
- **Database:** MySQL / MariaDB

---

## Fitur Utama

| Fitur | Deskripsi |
|---|---|
| Manajemen Buku | CRUD buku (judul, pengarang, ISBN, stok, sampul) |
| Manajemen Kategori | CRUD kategori buku |
| Manajemen Anggota | CRUD anggota perpustakaan |
| Peminjaman | Buat transaksi pinjam, stok otomatis berkurang |
| Pengembalian | Proses kembali + hitung denda keterlambatan otomatis |
| Dashboard | Ringkasan total buku, dipinjam, anggota aktif, total denda |
| Pencarian Realtime | Cari buku berdasarkan judul/pengarang (wire:model.live) |
| Island Panel | Panel denda berjalan & buku jatuh tempo (Livewire Island) |
| Indikator Stok | Update stok instan dengan wire:show / wire:text |
| Autentikasi | Login, register, proteksi middleware |

### Nilai Tambah (Opsional)
- Cetak/preview kartu anggota
- Export laporan peminjaman ke PDF
- Notifikasi buku jatuh tempo dalam 3 hari

---

## Kebutuhan Sistem

- PHP >= 8.3
- Composer >= 2.x
- Node.js >= 20.x & NPM
- MySQL >= 8.0 / MariaDB >= 10.6
- Laravel 13
- Livewire 4

---

## Langkah Instalasi

### 1. Clone Repositori

```bash
git clone https://github.com/username/simpus.git
cd simpus
```

### 2. Install Dependensi PHP

```bash
composer install
```

### 3. Install Dependensi Node.js

```bash
npm install
```

### 4. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env`, sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simpus
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database

```sql
CREATE DATABASE simpus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Jalankan Migrasi & Seeder

```bash
php artisan migrate --seed
```

### 7. Build Asset Frontend

```bash
npm run build
# atau untuk development:
npm run dev
```

### 8. Jalankan Server

```bash
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

---

## Akun Default (dari Seeder)

| Role | Email | Password |
|---|---|---|
| Admin | admin@simpus.id | password |
| Petugas | petugas@simpus.id | password |

---

## Struktur Database

### Tabel Utama

```
kategoris           → id, nama, deskripsi
bukus               → id, kategori_id, judul, pengarang, isbn, stok, stok_tersedia, sampul, tahun_terbit
anggotas            → id, user_id, nim, nama, prodi, no_hp, foto, aktif
peminjamans         → id, anggota_id, buku_id, tanggal_pinjam, tanggal_kembali_rencana, tanggal_kembali_aktual, denda, status
users               → id, name, email, password, role
```

### Relasi

- `Buku` belongsTo `Kategori`
- `Peminjaman` belongsTo `Anggota` + `Buku`
- `Anggota` belongsTo `User`
- `Buku` hasMany `Peminjaman`

---

## Komponen Livewire 4 yang Digunakan

| Komponen | Fitur Livewire 4 |
|---|---|
| `BookIndex` | `wire:model.live` untuk pencarian realtime |
| `LoanCreate` | Single-file component `.php` (Volt) |
| `DendaPanel` | Livewire **Island** (independen, lazy load) |
| `StockIndicator` | `wire:show` / `wire:text` untuk update tanpa reload |
| `LoanReturn` | `wire:sort` pada tabel |
| Notifikasi | Flash message via `$dispatch('notify')` (toast) |

---

## Tantangan Livewire 4 yang Dipenuhi

1. **Single-file component** — komponen Volt (`wire.php`) untuk form sederhana
2. **Island** — panel "denda berjalan / buku jatuh tempo" ter-update independen
3. **wire:sort** — drag-and-drop urutan antrian (opsional)
4. **wire:show / wire:text** — indikator stok real-time tanpa full reload

---

## Lisensi

Proyek akademik — Tugas Besar Pemrograman Web 2, Informatika UNSOED.
