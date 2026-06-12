<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('restrict');
            $table->string('judul');
            $table->string('pengarang');
            $table->string('isbn', 20)->unique()->nullable();
            $table->year('tahun_terbit')->nullable();
            $table->unsignedInteger('stok')->default(1);
            $table->unsignedInteger('stok_tersedia')->default(1);
            $table->string('sampul')->nullable(); // path gambar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
