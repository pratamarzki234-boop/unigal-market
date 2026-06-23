<x-admin-layout>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Ringkasan Platform</h2>
            <p class="text-sm text-gray-400 mt-0.5">Selamat datang kembali, {{ auth()->user()->name }}</p>
        </div>
        <div class="text-xs text-gray-400 bg-white px-3 py-1.5 rounded-xl border">
            {{ now()->isoFormat('D MMMM Y') }}
        </div>
    </div>

    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-gradient-to-br from-purple-700 to-purple-600 text-white
            rounded-2xl p-5 shadow-lg shadow-purple-200">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-purple-200 font-medium uppercase tracking-wide">Total User</p>
                <div class="bg-white/20 p-2 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a4 4 0 00-5-5M9 20H4v-2a4 4 0 015-5m4-4a4 4 0 110-8 4 4 0 010 8z"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold">{{ $totalUser }}</p>
            <p class="text-xs text-purple-300 mt-1">mahasiswa terdaftar</p>
        </div>

        <div class="bg-gradient-to-br from-yellow-600 to-yellow-500 text-white
            rounded-2xl p-5 shadow-lg shadow-yellow-200">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-yellow-100 font-medium uppercase tracking-wide">Total Jasa</p>
                <div class="bg-white/20 p-2 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold">{{ $totalJasa }}</p>
            <p class="text-xs text-yellow-100 mt-1">jasa aktif di platform</p>
        </div>

        <div class="bg-gradient-to-br from-teal-600 to-teal-500 text-white
            rounded-2xl p-5 shadow-lg shadow-teal-200">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-teal-100 font-medium uppercase tracking-wide">Transaksi</p>
                <div class="bg-white/20 p-2 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold">{{ $totalTransaksi }}</p>
            <p class="text-xs text-teal-100 mt-1">total pesanan</p>
        </div>
    </div>

    {{-- Menunggu Moderasi --}}
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-bold text-gray-700">Menunggu Moderasi</h3>
        @if($pending->count() > 0)
            <span class="bg-yellow-100 text-yellow-700 text-xs px-3 py-1
                rounded-full font-semibold">
                {{ $pending->count() }} pending
            </span>
        @endif
    </div>

    <div class="space-y-3">
        @forelse($pending as $jasa)
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50
                flex items-start gap-3 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center
                    flex-shrink-0 text-2xl bg-purple-50">
                    @if($jasa->kategori === 'IT') 💻
                    @elseif($jasa->kategori === 'Desain') 🎨
                    @elseif($jasa->kategori === 'Edukasi') 📚
                    @elseif($jasa->kategori === 'Bisnis') 📊
                    @else 🎬
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-sm text-gray-800">{{ $jasa->judul }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $jasa->user->name }} · {{ $jasa->kategori }} ·
                        Rp{{ number_format($jasa->harga, 0, ',', '.') }}
                    </p>
                    <div class="flex gap-2 mt-2.5">
                        <form method="POST" action="{{ route('admin.moderasi.setujui', $jasa) }}">
                            @csrf
                            <button type="submit"
                                class="bg-green-600 hover:bg-green-500 text-white text-xs
                                    px-4 py-1.5 rounded-xl transition font-medium shadow-sm">
                                ✓ Setujui
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.moderasi.tolak', $jasa) }}">
                            @csrf @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Tolak dan hapus jasa ini?')"
                                class="bg-red-50 hover:bg-red-100 text-red-600 text-xs
                                    px-4 py-1.5 rounded-xl transition font-medium border border-red-100">
                                ✗ Tolak
                            </button>
                        </form>
                    </div>
                </div>
                <div class="text-xs text-gray-300 flex-shrink-0">
                    {{ $jasa->created_at->diffForHumans() }}
                </div>
            </div>
        @empty
            <div class="text-center py-12 bg-white rounded-2xl border border-gray-50">
                <div class="text-4xl mb-2">🎉</div>
                <p class="text-gray-500 font-medium">Semua jasa sudah dimoderasi</p>
                <p class="text-xs text-gray-400 mt-1">Tidak ada konten yang menunggu</p>
            </div>
        @endforelse
    </div>
</x-admin-layout>