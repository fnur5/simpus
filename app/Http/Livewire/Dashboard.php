<?php

namespace App\Http\Livewire;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $totalBuku     = Buku::sum('stok');
        $bukuDipinjam  = Buku::sum('stok') - Buku::sum('stok_tersedia');
        $anggotaAktif  = Anggota::where('aktif', true)->count();
        $totalDenda    = Peminjaman::sum('denda');

        $pinjamanAktif = Peminjaman::with(['anggota', 'buku'])
            ->aktif()
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.dashboard.index', compact(
            'totalBuku',
            'bukuDipinjam',
            'anggotaAktif',
            'totalDenda',
            'pinjamanAktif',
        ))->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
