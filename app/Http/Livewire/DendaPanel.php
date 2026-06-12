<?php

namespace App\Http\Livewire;

use App\Models\Peminjaman;
use Carbon\Carbon;
use Livewire\Attributes\Lazy;
use Livewire\Component;

/**
 * Island component — di-render secara independen dari halaman utama.
 * Menampilkan daftar pinjaman yang terlambat / akan jatuh tempo.
 *
 * Gunakan di blade:
 *   <livewire:denda-panel lazy />
 */
#[Lazy]
class DendaPanel extends Component
{
    public function render()
    {
        // Pinjaman terlambat
        $terlambat = Peminjaman::with(['anggota', 'buku'])
            ->where('status', 'terlambat')
            ->latest('tanggal_kembali_rencana')
            ->take(10)
            ->get()
            ->map(fn($p) => array_merge($p->toArray(), [
                'denda_berjalan'  => $p->dendaBerjalan(),
                'hari_terlambat'  => Carbon::today()->diffInDays($p->tanggal_kembali_rencana),
            ]));

        // Akan jatuh tempo dalam 3 hari
        $jatuhTempo = Peminjaman::with(['anggota', 'buku'])
            ->jatuhTempo(3)
            ->get()
            ->map(fn($p) => array_merge($p->toArray(), [
                'sisa_hari' => Carbon::today()->diffInDays($p->tanggal_kembali_rencana, false),
            ]));

        return view('livewire.dashboard.denda-panel', compact('terlambat', 'jatuhTempo'));
    }
}
