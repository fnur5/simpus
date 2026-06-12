<?php

namespace App\Http\Livewire;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class LoanIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';
    public string $activeTab = 'aktif'; // aktif | semua

    // Form Peminjaman Baru
    public bool $showForm = false;
    public string $cariAnggota = '';
    public string $cariBuku = '';
    public ?int $anggotaId = null;
    public ?int $bukuId = null;
    public string $tanggalKembali = '';

    // Modal Pengembalian
    public bool $showReturnModal = false;
    public ?int $returnId = null;
    public int $dendaPreview = 0;

    public function mount(): void
    {
        $this->tanggalKembali = Carbon::today()->addDays(7)->format('Y-m-d');
    }

    protected function rules(): array
    {
        return [
            'anggotaId'    => 'required|exists:anggotas,id',
            'bukuId'       => 'required|exists:bukus,id',
            'tanggalKembali' => 'required|date|after_or_equal:today',
        ];
    }

    public function updatedSearch(): void { $this->resetPage(); }

    // ── Pencarian anggota & buku untuk dropdown ──────────────
    public function getAnggotaResultsProperty()
    {
        if (strlen($this->cariAnggota) < 2) return collect();
        return Anggota::where('aktif', true)
            ->where(fn($q) => $q->where('nama', 'like', '%' . $this->cariAnggota . '%')
                                ->orWhere('nim', 'like', '%' . $this->cariAnggota . '%'))
            ->take(5)->get();
    }

    public function getBukuResultsProperty()
    {
        if (strlen($this->cariBuku) < 2) return collect();
        return Buku::where('stok_tersedia', '>', 0)
            ->where(fn($q) => $q->where('judul', 'like', '%' . $this->cariBuku . '%')
                                ->orWhere('pengarang', 'like', '%' . $this->cariBuku . '%'))
            ->take(5)->get();
    }

    public function pilihAnggota(int $id): void
    {
        $this->anggotaId = $id;
        $anggota = Anggota::find($id);
        $this->cariAnggota = $anggota->nim . ' — ' . $anggota->nama;
    }

    public function pilihBuku(int $id): void
    {
        $this->bukuId = $id;
        $buku = Buku::find($id);
        $this->cariBuku = $buku->judul;
    }

    // ── Simpan Peminjaman Baru ───────────────────────────────
    public function simpanPeminjaman(): void
    {
        $this->validate();

        $anggota = Anggota::findOrFail($this->anggotaId);
        $buku = Buku::findOrFail($this->bukuId);

        if (!$anggota->bisaPinjam()) {
            $this->dispatch('notify', type: 'error', message: 'Anggota sudah mencapai batas 3 buku atau tidak aktif!');
            return;
        }

        if (!$buku->tersedia()) {
            $this->dispatch('notify', type: 'error', message: 'Stok buku habis!');
            return;
        }

        Peminjaman::create([
            'anggota_id'              => $this->anggotaId,
            'buku_id'                 => $this->bukuId,
            'tanggal_pinjam'          => Carbon::today(),
            'tanggal_kembali_rencana' => $this->tanggalKembali,
            'status'                  => 'dipinjam',
        ]);

        $buku->kurangiStok();

        $this->dispatch('notify', type: 'success', message: 'Peminjaman berhasil dicatat!');
        $this->showForm = false;
        $this->reset(['cariAnggota', 'cariBuku', 'anggotaId', 'bukuId']);
        $this->tanggalKembali = Carbon::today()->addDays(7)->format('Y-m-d');
    }

    // ── Modal Pengembalian ───────────────────────────────────
    public function bukaReturnModal(int $id): void
    {
        $this->returnId = $id;
        $peminjaman = Peminjaman::findOrFail($id);
        $this->dendaPreview = $peminjaman->hitungDenda();
        $this->showReturnModal = true;
    }

    public function prosesKembali(): void
    {
        $peminjaman = Peminjaman::findOrFail($this->returnId);
        $peminjaman->prosesPengembalian();

        $this->dispatch('notify', type: 'success', message: 'Buku berhasil dikembalikan. Denda: Rp ' . number_format($peminjaman->denda, 0, ',', '.'));
        $this->showReturnModal = false;
        $this->returnId = null;
        $this->dendaPreview = 0;
    }

    public function render()
    {
        $query = Peminjaman::with(['anggota', 'buku'])
            ->when($this->search, fn($q) => $q->whereHas('anggota', fn($q) => $q->where('nama', 'like', '%' . $this->search . '%')
                ->orWhere('nim', 'like', '%' . $this->search . '%'))
                ->orWhereHas('buku', fn($q) => $q->where('judul', 'like', '%' . $this->search . '%')))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus));

        if ($this->activeTab === 'aktif') {
            $query->aktif();
        }

        $peminjamans = $query->latest('tanggal_pinjam')->paginate(10);

        return view('livewire.loans.index', compact('peminjamans'))
            ->layout('layouts.app', ['title' => 'Peminjaman & Pengembalian']);
    }
}
