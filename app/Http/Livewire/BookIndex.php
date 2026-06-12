<?php

namespace App\Http\Livewire;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class BookIndex extends Component
{
    use WithPagination, WithFileUploads;

    // ── Filter & Search ─────────────────────────────────────
    public string $search = '';
    public string $filterKategori = '';
    public string $sortField = 'judul';
    public string $sortDirection = 'asc';

    // ── Form ────────────────────────────────────────────────
    public bool $showForm = false;
    public bool $isEditing = false;
    public ?int $editId = null;

    public string $judul = '';
    public string $pengarang = '';
    public string $isbn = '';
    public string $tahun_terbit = '';
    public int $stok = 1;
    public string $kategori_id = '';
    public $sampul = null;   // file upload

    // ── Konfirmasi Hapus ────────────────────────────────────
    public ?int $deleteId = null;
    public bool $showDeleteModal = false;

    protected function rules(): array
    {
        return [
            'judul'       => 'required|string|max:255',
            'pengarang'   => 'required|string|max:255',
            'isbn'        => 'nullable|string|max:20|unique:bukus,isbn,' . ($this->editId ?? 'NULL'),
            'tahun_terbit'=> 'nullable|digits:4|integer|min:1900|max:' . date('Y'),
            'stok'        => 'required|integer|min:1',
            'kategori_id' => 'required|exists:kategoris,id',
            'sampul'      => 'nullable|image|max:2048', // max 2 MB
        ];
    }

    // Reset pagination saat search berubah
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterKategori(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        $this->sortDirection = ($this->sortField === $field && $this->sortDirection === 'asc')
            ? 'desc' : 'asc';
        $this->sortField = $field;
    }

    // ── CRUD ────────────────────────────────────────────────
    public function openForm(): void
    {
        $this->reset(['judul', 'pengarang', 'isbn', 'tahun_terbit', 'stok', 'kategori_id', 'sampul', 'editId', 'isEditing']);
        $this->stok = 1;
        $this->showForm = true;
    }

    public function editBuku(int $id): void
    {
        $buku = Buku::findOrFail($id);
        $this->editId      = $buku->id;
        $this->judul       = $buku->judul;
        $this->pengarang   = $buku->pengarang;
        $this->isbn        = $buku->isbn ?? '';
        $this->tahun_terbit = $buku->tahun_terbit ?? '';
        $this->stok        = $buku->stok;
        $this->kategori_id = $buku->kategori_id;
        $this->isEditing   = true;
        $this->showForm    = true;
    }

    public function simpanBuku(): void
    {
        $this->validate();

        $data = [
            'judul'        => $this->judul,
            'pengarang'    => $this->pengarang,
            'isbn'         => $this->isbn ?: null,
            'tahun_terbit' => $this->tahun_terbit ?: null,
            'stok'         => $this->stok,
            'kategori_id'  => $this->kategori_id,
        ];

        if ($this->sampul) {
            $path = $this->sampul->store('sampul', 'public');
            $data['sampul'] = $path;
        }

        if ($this->isEditing) {
            $buku = Buku::findOrFail($this->editId);

            // Sesuaikan stok_tersedia jika stok total berubah
            $selisih = $this->stok - $buku->stok;
            $data['stok_tersedia'] = max(0, $buku->stok_tersedia + $selisih);

            // Hapus sampul lama jika diganti
            if ($this->sampul && $buku->sampul) {
                Storage::disk('public')->delete($buku->sampul);
            }

            $buku->update($data);
            $this->dispatch('notify', type: 'success', message: 'Buku berhasil diperbarui!');
        } else {
            $data['stok_tersedia'] = $this->stok;
            Buku::create($data);
            $this->dispatch('notify', type: 'success', message: 'Buku berhasil ditambahkan!');
        }

        $this->showForm = false;
        $this->reset(['judul', 'pengarang', 'isbn', 'tahun_terbit', 'stok', 'kategori_id', 'sampul', 'editId', 'isEditing']);
    }

    public function konfirmasiHapus(int $id): void
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function hapusBuku(): void
    {
        $buku = Buku::findOrFail($this->deleteId);

        if ($buku->peminjamans()->aktif()->exists()) {
            $this->dispatch('notify', type: 'error', message: 'Tidak dapat hapus — buku sedang dipinjam!');
        } else {
            if ($buku->sampul) {
                Storage::disk('public')->delete($buku->sampul);
            }
            $buku->delete();
            $this->dispatch('notify', type: 'success', message: 'Buku berhasil dihapus.');
        }

        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $bukus = Buku::with('kategori')
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('judul', 'like', '%' . $this->search . '%')
                  ->orWhere('pengarang', 'like', '%' . $this->search . '%')
                  ->orWhere('isbn', 'like', '%' . $this->search . '%');
            }))
            ->when($this->filterKategori, fn($q) => $q->where('kategori_id', $this->filterKategori))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        $kategoris = Kategori::orderBy('nama')->get();

        return view('livewire.books.index', compact('bukus', 'kategoris'))
            ->layout('layouts.app', ['title' => 'Manajemen Buku']);
    }
}
