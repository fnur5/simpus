<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Anggota</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data anggota perpustakaan</p>
        </div>
        <button wire:click="openForm" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Anggota
        </button>
    </div>

    {{-- Search & Filter --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5 flex flex-wrap gap-3">
        <div class="flex-1 min-w-[200px] relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
            <input wire:model.live="search" type="text" placeholder="Cari nama atau NIM..." class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-300">
        </div>
        <select wire:model.live="filterAktif" class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-300">
            <option value="">Semua Status</option>
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
        </select>
    </div>

    {{-- Tabel Anggota --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm" wire:loading.class="opacity-50">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Anggota</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">NIM</th>
                    <th class="px-4 py-3 text-left hidden lg:table-cell">No. HP</th>
                    <th class="px-4 py-3 text-center">Pinjaman Aktif</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($anggotas as $a)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-sm shrink-0">
                                {{ substr($a->nama, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $a->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $a->prodi }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-gray-600 font-mono text-xs">{{ $a->nim }}</td>
                    <td class="px-4 py-3 hidden lg:table-cell text-gray-500 text-xs">{{ $a->no_hp ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="{{ $a->pinjaman_aktif > 0 ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600' }} text-xs font-semibold px-2.5 py-0.5 rounded-full">
                            {{ $a->pinjaman_aktif }}/3
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($a->aktif)
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Aktif</span>
                        @else
                        <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <button wire:click="editAnggota({{ $a->id }})" class="text-indigo-600 hover:text-indigo-800 text-xs font-medium px-2 py-1 rounded hover:bg-indigo-50 transition-colors">Edit</button>
                            <button wire:click="konfirmasiHapus({{ $a->id }})" class="text-red-500 hover:text-red-700 text-xs font-medium px-2 py-1 rounded hover:bg-red-50 transition-colors">Hapus</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-gray-400">Tidak ada anggota ditemukan</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $anggotas->links() }}</div>
    </div>

    {{-- Modal Form --}}
    @if($showForm)
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 overflow-y-auto max-h-[90vh]">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Edit Anggota' : 'Tambah Anggota Baru' }}</h2>
                <button wire:click="$set('showForm', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">NIM *</label>
                    <input wire:model="nim" type="text" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300" placeholder="H1A021xxx">
                    @error('nim')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                    <input wire:model="nama" type="text" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300" placeholder="Nama mahasiswa">
                    @error('nama')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Program Studi *</label>
                        <input wire:model="prodi" type="text" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @error('prodi')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">No. HP</label>
                        <input wire:model="no_hp" type="tel" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <input wire:model="aktif" type="checkbox" id="aktif" class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-300">
                    <label for="aktif" class="text-sm text-gray-700">Anggota aktif</label>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                <button wire:click="$set('showForm', false)" class="text-sm text-gray-600 hover:text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-100 transition-colors">Batal</button>
                <button wire:click="simpanAnggota" wire:loading.attr="disabled" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="simpanAnggota">{{ $isEditing ? 'Simpan Perubahan' : 'Tambah Anggota' }}</span>
                    <span wire:loading wire:target="simpanAnggota">Menyimpan...</span>
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Hapus --}}
    @if($showDeleteModal)
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4 p-6 text-center">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
            <h3 class="text-base font-semibold text-gray-900 mb-2">Hapus Anggota?</h3>
            <p class="text-sm text-gray-500 mb-5">Anggota dengan pinjaman aktif tidak dapat dihapus.</p>
            <div class="flex gap-3 justify-center">
                <button wire:click="$set('showDeleteModal', false)" class="px-4 py-2 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50">Batal</button>
                <button wire:click="hapusAnggota" class="px-4 py-2 text-sm text-white bg-red-500 hover:bg-red-600 rounded-lg">Ya, Hapus</button>
            </div>
        </div>
    </div>
    @endif
</div>
