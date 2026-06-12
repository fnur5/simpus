<?php

use App\Http\Livewire\BookIndex;
use App\Http\Livewire\Dashboard;
use App\Http\Livewire\LoanIndex;
use App\Http\Livewire\MemberIndex;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard
Route::get('/', fn() => redirect()->route('dashboard'));

// Grup autentikasi (semua halaman wajib login)
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::get('/buku', BookIndex::class)->name('books.index');

    Route::get('/anggota', MemberIndex::class)->name('members.index');

    Route::get('/peminjaman', LoanIndex::class)->name('loans.index');
});

// Autentikasi bawaan Laravel (Breeze / manual)
require __DIR__ . '/auth.php';
