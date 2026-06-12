<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas';

    protected $fillable = [
        'user_id',
        'nim',
        'nama',
        'prodi',
        'no_hp',
        'foto',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    // ─── Relasi ─────────────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'anggota_id');
    }

    // ─── Helpers ────────────────────────────────────────────
    /**
     * Jumlah buku yang sedang aktif dipinjam anggota ini.
     */
    public function jumlahPinjamanAktif(): int
    {
        return $this->peminjamans()
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->count();
    }

    public function bisaPinjam(): bool
    {
        return $this->aktif && $this->jumlahPinjamanAktif() < 3;
    }

    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : asset('images/default-avatar.png');
    }
}
