<?php

namespace App\Http\Livewire;

use App\Models\Anggota;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class MemberIndex extends Component
{
    use WithPagination, WithFileUploads;

    public string $search = '';
    public string $filterAktif = '';

    // Form fields
    public bool $showForm = false;
    public bool $isEditing = false;
    public ?int $editId = null;

    public string $nim = '';
    public string $nama = '';
    public string $prodi = 'Informatika';
    public string $no_hp = '';
    public bool $aktif = true;
    public $foto = null;

    // Konfirmasi hapus
    public ?int $deleteId = null;
    public bool $showDeleteModal = false;

    protected function rules(): array
    {
        return [
            'nim'   => 'required|string|max:20|unique:anggotas,nim,' . ($this->editId ?? 'NULL'),
            'nama'  => 'required|string|max:255',
            'prodi' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'aktif' => 'boolean',
            'foto'  => 'nullable|image|max:1024',
        ];
    }

    public function updatedSearch(): void { $this->resetPage(); }

    public function openForm(): void
    {
        $this->reset(['nim', 'nama', 'prodi', 'no_hp', 'foto', 'editId', 'isEditing']);
        $this->prodi = 'Informatika';
        $this->aktif = true;
        $this->showForm = true;
    }

    public function editAnggota(int $id): void
    {
        $anggota = Anggota::findOrFail($id);
        $this->editId  = $anggota->id;
        $this->nim     = $anggota->nim;
        $this->nama    = $anggota->nama;
        $this->prodi   = $anggota->prodi;
        $this->no_hp   = $anggota->no_hp ?? '';
        $this->aktif   = $anggota->aktif;
        $this->isEditing = true;
        $this->showForm  = true;
    }

    public function simpanAnggota(): void
    {
        $this->validate();

        $data = [
            'nim'   => $this->nim,
            'nama'  => $this->nama,
            'prodi' => $this->prodi,
            'no_hp' => $this->no_hp ?: null,
            'aktif' => $this->aktif,
        ];

        if ($this->foto) {
            $data['foto'] = $this->foto->store('anggota', 'public');
        }

        if ($this->isEditing) {
            Anggota::findOrFail($this->editId)->update($data);
            $this->dispatch('notify', type: 'success', message: 'Data anggota diperbarui!');
        } else {
            Anggota::create($data);
            $this->dispatch('notify', type: 'success', message: 'Anggota baru ditambahkan!');
        }

        $this->showForm = false;
        $this->reset(['nim', 'nama', 'prodi', 'no_hp', 'foto', 'editId', 'isEditing']);
    }

    public function konfirmasiHapus(int $id): void
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function hapusAnggota(): void
    {
        $anggota = Anggota::findOrFail($this->deleteId);

        if ($anggota->jumlahPinjamanAktif() > 0) {
            $this->dispatch('notify', type: 'error', message: 'Anggota masih memiliki pinjaman aktif!');
        } else {
            $anggota->delete();
            $this->dispatch('notify', type: 'success', message: 'Anggota dihapus.');
        }

        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $anggotas = Anggota::withCount(['peminjamans as pinjaman_aktif' => fn($q) => $q->aktif()])
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('nim', 'like', '%' . $this->search . '%');
            }))
            ->when($this->filterAktif !== '', fn($q) => $q->where('aktif', (bool) $this->filterAktif))
            ->orderBy('nama')
            ->paginate(10);

        return view('livewire.members.index', compact('anggotas'))
            ->layout('layouts.app', ['title' => 'Manajemen Anggota']);
    }
}
