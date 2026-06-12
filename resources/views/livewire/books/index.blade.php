<div>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Buku</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola koleksi buku perpustakaan</p>
        </div>
        <button wire:click="openForm" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Buku
        </button>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5 flex flex-wrap gap-3">
        {{-- Search Realtime (wire:model.live) --}}
        <div class="flex-1 min-w-[200px]">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
                <input
                    wire:model.live="search"
                    type="text"
                    placeholder="Cari judul, pengarang, ISBN..."
                    class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-300"
                >
                {{-- Indikator loading pencarian --}}
                <div wire:loading wire:target="search" class="absolute right-3 top-1/2 -translate-y-1/2">
                    <svg class="w-4 h-4 animate-spin text-indigo-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                </div>
            </div>
        </div>

        {{-- Filter Kategori --}}
        <select wire:model.live="filterKategori" class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-300">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $k)
            <option value="{{ $k->id }}">{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>

    {{-- Tabel Buku --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left w-12">#</th>
                    <th class="px-4 py-3 text-left cursor-pointer hover:text-gray-800" wire:click="sortBy('judul')">
                        Judul / Pengarang
                        @if($sortField === 'judul')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Kategori</th>
                    <th class="px-4 py-3 text-left hidden lg:table-cell">ISBN</th>
                    <th class="px-4 py-3 text-center">Stok</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50" wire:loading.class="opacity-50">
                @forelse($bukus as $buku)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 text-gray-400 text-xs">{{ $buku->id }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if($buku->sampul)
                            <img src="{{ asset('storage/' . $buku->sampul) }}" alt="sampul" class="w-10 h-14 object-cover rounded shadow-sm">
                            @else
                            <div class="w-10 h-14 bg-indigo-100 rounded flex items-center justify-center text-indigo-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253"/></svg>
                            </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-800">{{ $buku->judul }}</p>
                                <p class="text-xs text-gray-500">{{ $buku->pengarang }}</p>
                                @if($buku->tahun_terbit)
                                <p class="text-xs text-gray-400">{{ $buku->tahun_terbit }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <span class="bg-indigo-50 text-indigo-700 text-xs px-2 py-0.5 rounded-full">{{ $buku->kategori->nama ?? '-' }}</span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell text-gray-500 text-xs font-mono">{{ $buku->isbn ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        {{-- Indikator stok dengan wire:show --}}
                        <div class="flex flex-col items-center gap-1">
                            <span class="font-semibold {{ $buku->stok_tersedia > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $buku->stok_tersedia }}/{{ $buku->stok }}
                            </span>
                            @if($buku->stok_tersedia === 0)
                            <span wire:show class="text-xs text-red-500 font-medium">Habis</span>
                            @elseif($buku->stok_tersedia === 1)
                            <span wire:show class="text-xs text-orange-500">Sisa 1</span>
                            @else
                            <span wire:show class="text-xs text-green-500">Tersedia</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <button wire:click="editBuku({{ $buku->id }})" class="text-indigo-600 hover:text-indigo-800 text-xs font-medium px-2 py-1 rounded hover:bg-indigo-50 transition-colors">Edit</button>
                            <button wire:click="konfirmasiHapus({{ $buku->id }})" class="text-red-500 hover:text-red-700 text-xs font-medium px-2 py-1 rounded hover:bg-red-50 transition-colors">Hapus</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                        <p class="text-lg mb-1">📚</p>
                        <p>Tidak ada buku ditemukan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $bukus->links() }}
        </div>
    </div>

    {{-- Modal Form Buku --}}
    @if($showForm)
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/50" x-data x-on:keydown.escape.window="$wire.set('showForm', false)">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 overflow-y-auto max-h-[90vh]">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Edit Buku' : 'Tambah Buku Baru' }}</h2>
                <button wire:click="$set('showForm', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Judul Buku *</label>
                    <input wire:model="judul" type="text" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300" placeholder="Masukkan judul buku">
                    @error('judul')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Pengarang *</label>
                    <input wire:model="pengarang" type="text" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300" placeholder="Nama pengarang">
                    @error('pengarang')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">ISBN</label>
                        <input wire:model="isbn" type="text" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300" placeholder="978-xxx">
                        @error('isbn')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Tahun Terbit</label>
                        <input wire:model="tahun_terbit" type="number" min="1900" max="{{ date('Y') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300" placeholder="{{ date('Y') }}">
                        @error('tahun_terbit')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Kategori *</label>
                        <select wire:model="kategori_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                            <option value="">Pilih kategori</option>
                            @foreach($kategoris as $k)
                            <option value="{{ $k->id }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Stok *</label>
                        <input wire:model="stok" type="number" min="1" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @error('stok')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Sampul Buku</label>
                    <input wire:model="sampul" type="file" accept="image/*" class="w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    @error('sampul')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    {{-- Preview upload --}}
                    @if($sampul)
                    <img src="{{ $sampul->temporaryUrl() }}" class="mt-2 h-24 rounded shadow-sm object-cover">
                    @endif
                    <div wire:loading wire:target="sampul" class="mt-1 text-xs text-indigo-500">Mengupload...</div>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                <button wire:click="$set('showForm', false)" class="text-sm text-gray-600 hover:text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-100 transition-colors">Batal</button>
                <button wire:click="simpanBuku" wire:loading.attr="disabled" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="simpanBuku">{{ $isEditing ? 'Simpan Perubahan' : 'Tambah Buku' }}</span>
                    <span wire:loading wire:target="simpanBuku">Menyimpan...</span>
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Konfirmasi Hapus --}}
    @if($showDeleteModal)
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4 p-6 text-center">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
            <h3 class="text-base font-semibold text-gray-900 mb-2">Hapus Buku?</h3>
            <p class="text-sm text-gray-500 mb-5">Tindakan ini tidak dapat dibatalkan. Buku yang sedang dipinjam tidak dapat dihapus.</p>
            <div class="flex gap-3 justify-center">
                <button wire:click="$set('showDeleteModal', false)" class="px-4 py-2 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">Batal</button>
                <button wire:click="hapusBuku" class="px-4 py-2 text-sm text-white bg-red-500 hover:bg-red-600 rounded-lg transition-colors">Ya, Hapus</button>
            </div>
        </div>
    </div>
    @endif
</div>
