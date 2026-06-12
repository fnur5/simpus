<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggotas')->onDelete('restrict');
            $table->foreignId('buku_id')->constrained('bukus')->onDelete('restrict');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali_rencana'); // batas pengembalian
            $table->date('tanggal_kembali_aktual')->nullable(); // saat dikembalikan
            $table->unsignedInteger('denda')->default(0); // dalam rupiah
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
