<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="px-5 py-4 border-b border-gray-100">
        <h2 class="text-sm font-semibold text-gray-800">⚠ Denda & Jatuh Tempo</h2>
    </div>

    <div class="divide-y divide-gray-50">
        {{-- Terlambat --}}
        @if($terlambat->isNotEmpty())
        <div class="px-4 py-3">
            <p class="text-xs font-semibold text-red-500 uppercase tracking-wide mb-2">Terlambat</p>
            @foreach($terlambat as $p)
            <div class="flex items-start justify-between py-1.5">
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium text-gray-800 truncate">{{ $p['buku']['judul'] }}</p>
                    <p class="text-xs text-gray-500">{{ $p['anggota']['nama'] }} · {{ $p['hari_terlambat'] }} hari</p>
                </div>
                {{-- wire:text untuk update instan --}}
                <span wire:text class="ml-2 text-xs font-bold text-red-600 whitespace-nowrap">
                    Rp {{ number_format($p['denda_berjalan'], 0, ',', '.') }}
                </span>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Akan jatuh tempo --}}
        @if($jatuhTempo->isNotEmpty())
        <div class="px-4 py-3">
            <p class="text-xs font-semibold text-orange-500 uppercase tracking-wide mb-2">Akan Jatuh Tempo</p>
            @foreach($jatuhTempo as $p)
            <div class="flex items-start justify-between py-1.5">
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium text-gray-800 truncate">{{ $p['buku']['judul'] }}</p>
                    <p class="text-xs text-gray-500">{{ $p['anggota']['nama'] }}</p>
                </div>
                <span wire:show class="ml-2 text-xs font-semibold text-orange-600 whitespace-nowrap">
                    {{ $p['sisa_hari'] }} hari lagi
                </span>
            </div>
            @endforeach
        </div>
        @endif

        @if($terlambat->isEmpty() && $jatuhTempo->isEmpty())
        <div class="px-4 py-8 text-center">
            <p class="text-2xl mb-2">✅</p>
            <p class="text-xs text-gray-400">Semua pinjaman tepat waktu</p>
        </div>
        @endif
    </div>
</div>
