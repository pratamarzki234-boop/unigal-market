<x-app-layout>
    <div class="relative min-h-screen overflow-hidden">
        {{-- Watermark --}}
        <img src="{{ asset('images/logo-unigal.png') }}" alt=""
            class="pointer-events-none select-none fixed top-1/2 left-1/2
                -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px]
                object-contain opacity-[0.04] z-0">

        <div class="relative z-10">
            {{-- Hero --}}
            <div class="bg-gradient-to-br from-purple-900 via-purple-800 to-purple-700 px-6 py-10">
                <div class="max-w-2xl mx-auto">
                    <p class="text-purple-300 text-sm mb-1">Selamat datang 👋</p>
                    <h1 class="text-white text-2xl font-bold mb-1">
                        Halo, {{ auth()->user()->name }}!
                    </h1>
                    <p class="text-purple-300 text-sm mb-5">
                        Temukan atau tawarkan jasa terbaik di kampus UNIGAL
                    </p>
                    <form method="GET" action="{{ route('dashboard') }}">
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                        <div class="flex items-center bg-white rounded-2xl px-4 py-3 gap-3
                            shadow-xl focus-within:ring-2 focus-within:ring-yellow-400 transition">
                            <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                            </svg>
                            <input type="text" name="search"
                                placeholder="Cari jasa, misal: desain logo..."
                                value="{{ request('search') }}"
                                class="flex-1 text-sm outline-none text-gray-700 bg-transparent">
                            <button type="submit"
                                class="bg-purple-700 hover:bg-purple-600 text-white text-xs
                                    px-4 py-1.5 rounded-xl transition">
                                Cari
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="px-4 py-5 max-w-4xl mx-auto">
                {{-- Filter Kategori --}}
                @php
                    $kategoriList = [
                        'Semua' => '🗂',
                        'IT'    => '💻',
                        'Desain'=> '🎨',
                        'Edukasi'=> '📚',
                        'Bisnis'=> '📊',
                        'Video' => '🎬',
                    ];
                @endphp
                <div class="flex gap-3 overflow-x-auto mb-6 pb-1 scrollbar-hide">
                    @foreach($kategoriList as $kat => $icon)
                        <a href="{{ route('dashboard', ['kategori' => $kat]) }}"
                            class="flex flex-col items-center gap-1.5 min-w-fit">
                            <div class="w-13 h-13 w-14 h-14 rounded-2xl flex items-center justify-center
                                text-xl shadow-sm transition transform hover:scale-105
                                {{ $kategori === $kat
                                    ? 'bg-purple-700 shadow-purple-200 shadow-md'
                                    : 'bg-white hover:bg-purple-50 border border-gray-100' }}">
                                {{ $icon }}
                            </div>
                            <span class="text-xs font-medium
                                {{ $kategori === $kat ? 'text-purple-700' : 'text-gray-500' }}">
                                {{ $kat }}
                            </span>
                        </a>
                    @endforeach
                </div>

                {{-- Judul Section --}}
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-gray-800">
                        @if(request('search'))
                            Hasil pencarian "{{ request('search') }}"
                        @elseif($kategori !== 'Semua')
                            Jasa kategori {{ $kategori }}
                        @else
                            Jasa terpopuler
                        @endif
                    </h2>
                    <span class="text-xs text-gray-400">{{ $jasaList->count() }} jasa</span>
                </div>

                {{-- Grid Jasa --}}
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @forelse($jasaList as $jasa)
                        <div class="bg-white rounded-2xl shadow-sm hover:shadow-md
                            transition overflow-hidden border border-gray-50
                            hover:border-purple-100 group">
                            {{-- Thumbnail --}}
                            <div class="h-28 flex items-center justify-center relative
                                {{ $jasa->kategori === 'IT' ? 'bg-gradient-to-br from-purple-100 to-purple-50'
                                : ($jasa->kategori === 'Desain' ? 'bg-gradient-to-br from-yellow-100 to-yellow-50'
                                : ($jasa->kategori === 'Edukasi' ? 'bg-gradient-to-br from-blue-100 to-blue-50'
                                : ($jasa->kategori === 'Bisnis' ? 'bg-gradient-to-br from-green-100 to-green-50'
                                : 'bg-gradient-to-br from-red-100 to-red-50'))) }}">
                                <span class="text-4xl group-hover:scale-110 transition transform">
                                    @if($jasa->kategori === 'IT') 💻
                                    @elseif($jasa->kategori === 'Desain') 🎨
                                    @elseif($jasa->kategori === 'Edukasi') 📚
                                    @elseif($jasa->kategori === 'Bisnis') 📊
                                    @else 🎬
                                    @endif
                                </span>
                                {{-- Badge kategori --}}
                                <span class="absolute top-2 left-2 text-xs px-2 py-0.5 rounded-full font-medium
                                    {{ $jasa->kategori === 'IT' ? 'bg-purple-100 text-purple-700'
                                    : ($jasa->kategori === 'Desain' ? 'bg-yellow-100 text-yellow-700'
                                    : ($jasa->kategori === 'Edukasi' ? 'bg-blue-100 text-blue-700'
                                    : ($jasa->kategori === 'Bisnis' ? 'bg-green-100 text-green-700'
                                    : 'bg-red-100 text-red-700'))) }}">
                                    {{ $jasa->kategori }}
                                </span>
                            </div>

                            <div class="p-3">
                                <p class="font-semibold text-sm text-gray-800 leading-tight mb-1 line-clamp-2">
                                    {{ $jasa->judul }}
                                </p>
                                <p class="text-xs text-gray-400 mb-2">@ {{ $jasa->user->name }}</p>

                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-bold text-sm text-purple-700">
                                        Rp{{ number_format($jasa->harga, 0, ',', '.') }}
                                    </span>
                                    @if($jasa->rating > 0)
                                        <span class="text-xs text-yellow-600 flex items-center gap-0.5">
                                            ⭐ {{ $jasa->rating }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-300">Baru</span>
                                    @endif
                                </div>

                                @if($jasa->user_id !== auth()->id())
                                    <form method="POST" action="{{ route('pesanan.store') }}">
                                        @csrf
                                        <input type="hidden" name="jasa_id" value="{{ $jasa->id }}">
                                        <button type="submit"
                                            class="w-full bg-purple-700 hover:bg-purple-600
                                                text-white text-xs py-2 rounded-xl transition
                                                font-medium shadow-sm hover:shadow-md">
                                            Pesan Sekarang
                                        </button>
                                    </form>
                                @else
                                    <div class="w-full bg-gray-100 text-gray-400 text-xs
                                        py-2 rounded-xl text-center">
                                        Jasa milikmu
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 md:col-span-3 text-center py-16 text-gray-400">
                            <div class="text-5xl mb-3">🔍</div>
                            <p class="font-medium text-gray-500">Belum ada jasa tersedia</p>
                            <p class="text-xs mt-1">Coba kategori lain atau jadilah yang pertama!</p>
                            <a href="{{ route('jasa.create') }}"
                                class="inline-block mt-4 bg-purple-700 text-white text-xs
                                    px-5 py-2 rounded-xl hover:bg-purple-600 transition">
                                + Unggah Jasa
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>