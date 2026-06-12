<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';

    protected $fillable = [
        'kategori_id',
        'judul',
        'pengarang',
        'isbn',
        'tahun_terbit',
        'stok',
        'stok_tersedia',
        'sampul',
    ];

    protected $casts = [
        'stok' => 'integer',
        'stok_tersedia' => 'integer',
    ];

    // ─── Relasi ─────────────────────────────────────────────
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    // ─── Accessor ───────────────────────────────────────────
    public function getSampulUrlAttribute(): string
    {
        return $this->sampul
            ? asset('storage/' . $this->sampul)
            : asset('images/no-cover.png');
    }

    // ─── Helpers ────────────────────────────────────────────
    public function tersedia(): bool
    {
        return $this->stok_tersedia > 0;
    }

    public function kurangiStok(): void
    {
        if ($this->stok_tersedia <= 0) {
            throw new \Exception("Stok buku habis.");
        }
        $this->decrement('stok_tersedia');
    }

    public function tambahStok(): void
    {
        if ($this->stok_tersedia >= $this->stok) {
            throw new \Exception("Stok sudah penuh.");
        }
        $this->increment('stok_tersedia');
    }
}
