<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Peminjaman & Pengembalian</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola transaksi sirkulasi buku</p>
        </div>
        <button wire:click="$set('showForm', true)" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Pinjam Buku
        </button>
    </div>

    {{-- Tab & Filter --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5">
        <div class="flex flex-wrap items-center gap-3">
            {{-- Tabs --}}
            <div class="flex bg-gray-100 rounded-lg p-1 gap-1">
                <button wire:click="$set('activeTab', 'aktif')" class="{{ $activeTab === 'aktif' ? 'bg-white shadow-sm text-indigo-700' : 'text-gray-600 hover:text-gray-800' }} text-xs font-medium px-3 py-1.5 rounded-md transition-all">Aktif</button>
                <button wire:click="$set('activeTab', 'semua')" class="{{ $activeTab === 'semua' ? 'bg-white shadow-sm text-indigo-700' : 'text-gray-600 hover:text-gray-800' }} text-xs font-medium px-3 py-1.5 rounded-md transition-all">Semua Riwayat</button>
            </div>

            {{-- Search --}}
            <div class="flex-1 min-w-[180px] relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
                <input wire:model.live="search" type="text" placeholder="Cari anggota atau buku..." class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>

            @if($activeTab === 'semua')
            <select wire:model.live="filterStatus" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
                <option value="">Semua Status</option>
                <option value="dipinjam">Dipinjam</option>
                <option value="terlambat">Terlambat</option>
                <option value="dikembalikan">Dikembalikan</option>
            </select>
            @endif
        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm" wire:loading.class="opacity-50">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Anggota</th>
                    <th class="px-4 py-3 text-left">Buku</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Tgl Pinjam</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Batas Kembali</th>
                    <th class="px-4 py-3 text-center">Denda</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($peminjamans as $p)
                <tr class="hover:bg-gray-50 transition-colors {{ $p->status === 'terlambat' ? 'bg-red-50/30' : '' }}">
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800">{{ $p->anggota->nama }}</p>
                        <p class="text-xs text-gray-500">{{ $p->anggota->nim }}</p>
                    </td>
                    <td class="px-4 py-3">
                        <p class="text-gray-700 max-w-[180px] truncate">{{ $p->buku->judul }}</p>
                        <p class="text-xs text-gray-500">{{ $p->buku->pengarang }}</p>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-gray-500 text-xs">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                    <td class="px-4 py-3 hidden md:table-cell text-xs {{ $p->terlambat() ? 'text-red-600 font-semibold' : 'text-gray-500' }}">
                        {{ $p->tanggal_kembali_rencana->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3 text-center text-xs font-semibold {{ $p->dendaBerjalan() > 0 ? 'text-red-600' : 'text-gray-400' }}">
                        {{ $p->dendaBerjalan() > 0 ? 'Rp '.number_format($p->dendaBerjalan(),0,',','.') : '-' }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($p->status === 'dipinjam')
                            <span class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full">Dipinjam</span>
                        @elseif($p->status === 'terlambat')
                            <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">Terlambat</span>
                        @else
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Dikembalikan</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if(in_array($p->status, ['dipinjam', 'terlambat']))
                        <button wire:click="bukaReturnModal({{ $p->id }})" class="bg-green-500 hover:bg-green-600 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                            Kembalikan
                        </button>
                        @else
                        <span class="text-xs text-gray-400">{{ $p->tanggal_kembali_aktual?->format('d M Y') ?? '-' }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-10 text-center text-gray-400">Tidak ada data peminjaman</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $peminjamans->links() }}</div>
    </div>

    {{-- Modal Form Peminjaman Baru --}}
    @if($showForm)
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/50" x-data x-on:keydown.escape.window="$wire.set('showForm', false)">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900">Form Peminjaman Buku</h2>
                <button wire:click="$set('showForm', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                {{-- Cari Anggota --}}
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Anggota (NIM / Nama) *</label>
                    <input wire:model.live="cariAnggota" type="text" placeholder="Ketik NIM atau nama anggota..." class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    @if($this->anggotaResults->isNotEmpty() && !$anggotaId)
                    <div class="mt-1 border border-gray-200 rounded-lg shadow-sm divide-y divide-gray-100 max-h-32 overflow-y-auto">
                        @foreach($this->anggotaResults as $a)
                        <button wire:click="pilihAnggota({{ $a->id }})" class="w-full text-left px-3 py-2 hover:bg-indigo-50 text-sm transition-colors">
                            <span class="font-medium">{{ $a->nim }}</span> — {{ $a->nama }}
                            <span class="text-xs text-gray-500">({{ $a->jumlahPinjamanAktif() }}/3 pinjaman)</span>
                        </button>
                        @endforeach
                    </div>
                    @endif
                    @error('anggotaId')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Cari Buku --}}
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Buku *</label>
                    <input wire:model.live="cariBuku" type="text" placeholder="Cari judul atau pengarang..." class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    @if($this->bukuResults->isNotEmpty() && !$bukuId)
                    <div class="mt-1 border border-gray-200 rounded-lg shadow-sm divide-y divide-gray-100 max-h-32 overflow-y-auto">
                        @foreach($this->bukuResults as $b)
                        <button wire:click="pilihBuku({{ $b->id }})" class="w-full text-left px-3 py-2 hover:bg-indigo-50 text-sm transition-colors">
                            {{ $b->judul }}
                            <span class="text-xs text-green-600 ml-1">(stok: {{ $b->stok_tersedia }})</span>
                        </button>
                        @endforeach
                    </div>
                    @endif
                    @error('bukuId')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Tanggal Kembali --}}
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Kembali Rencana *</label>
                    <input wire:model="tanggalKembali" type="date" min="{{ date('Y-m-d') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    @error('tanggalKembali')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <p class="text-xs text-gray-400">Denda keterlambatan: Rp 1.000/hari</p>
            </div>
            <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                <button wire:click="$set('showForm', false)" class="text-sm text-gray-600 hover:text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-100 transition-colors">Batal</button>
                <button wire:click="simpanPeminjaman" wire:loading.attr="disabled" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="simpanPeminjaman">Proses Peminjaman</span>
                    <span wire:loading wire:target="simpanPeminjaman">Memproses...</span>
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Pengembalian --}}
    @if($showReturnModal)
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4 p-6 text-center">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-base font-semibold text-gray-900 mb-2">Konfirmasi Pengembalian</h3>
            @if($dendaPreview > 0)
            <div class="bg-red-50 border border-red-100 rounded-xl p-3 mb-4">
                <p class="text-sm text-red-700 font-medium">Denda Keterlambatan</p>
                <p class="text-2xl font-bold text-red-600">Rp {{ number_format($dendaPreview, 0, ',', '.') }}</p>
            </div>
            @else
            <p class="text-sm text-gray-500 mb-4">Buku dikembalikan tepat waktu, tidak ada denda.</p>
            @endif
            <div class="flex gap-3 justify-center">
                <button wire:click="$set('showReturnModal', false)" class="px-4 py-2 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50">Batal</button>
                <button wire:click="prosesKembali" class="px-4 py-2 text-sm text-white bg-green-500 hover:bg-green-600 rounded-lg">Konfirmasi Kembali</button>
            </div>
        </div>
    </div>
    @endif
</div>
