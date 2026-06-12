<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'anggota_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_kembali_rencana',
        'tanggal_kembali_aktual',
        'denda',
        'status',
    ];

    protected $casts = [
        'tanggal_pinjam'           => 'date',
        'tanggal_kembali_rencana'  => 'date',
        'tanggal_kembali_aktual'   => 'date',
        'denda'                    => 'integer',
    ];

    // Denda per hari (Rupiah)
    const DENDA_PER_HARI = 1000;

    // ─── Relasi ─────────────────────────────────────────────
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    // ─── Helpers ────────────────────────────────────────────

    /**
     * Hitung denda berdasarkan tanggal pengembalian aktual vs rencana.
     * Jika tanggal_kembali_aktual null, gunakan hari ini.
     */
    public function hitungDenda(): int
    {
        $batas = $this->tanggal_kembali_rencana;
        $aktual = $this->tanggal_kembali_aktual ?? Carbon::today();

        if ($aktual->lte($batas)) {
            return 0;
        }

        $terlambat = $batas->diffInDays($aktual);
        return $terlambat * self::DENDA_PER_HARI;
    }

    /**
     * Denda berjalan (real-time, belum dikembalikan).
     */
    public function dendaBerjalan(): int
    {
        if ($this->tanggal_kembali_aktual) {
            return $this->denda;
        }
        return $this->hitungDenda();
    }

    public function terlambat(): bool
    {
        if ($this->tanggal_kembali_aktual) {
            return $this->denda > 0;
        }
        return Carbon::today()->gt($this->tanggal_kembali_rencana);
    }

    /**
     * Proses pengembalian buku: update status, catat tanggal, hitung denda, kembalikan stok.
     */
    public function prosesPengembalian(): void
    {
        $this->tanggal_kembali_aktual = Carbon::today();
        $this->denda = $this->hitungDenda();
        $this->status = $this->denda > 0 ? 'terlambat' : 'dikembalikan';
        $this->save();

        // Kembalikan stok buku
        $this->buku->tambahStok();
    }

    // ─── Scope ──────────────────────────────────────────────
    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['dipinjam', 'terlambat']);
    }

    public function scopeJatuhTempo($query, int $hari = 3)
    {
        return $query->aktif()
            ->whereBetween('tanggal_kembali_rencana', [
                Carbon::today(),
                Carbon::today()->addDays($hari),
            ]);
    }
}
