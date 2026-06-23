<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'JasaKampus UNIGAL' }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-gradient-to-r from-purple-900 via-purple-800 to-purple-900
        text-white px-6 py-3 flex items-center justify-between
        shadow-lg sticky top-0 z-40">
        <div class="flex items-center gap-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl overflow-hidden flex items-center
                    justify-center bg-white/10 backdrop-blur p-1">
                    <img src="{{ asset('images/logo-unigal.png') }}"
                        alt="Logo UNIGAL" class="w-full h-full object-contain">
                </div>
                <div>
                    <div class="font-bold text-sm tracking-wide">JasaKampus</div>
                    <div class="text-xs text-purple-300">UNIGAL Ciamis</div>
                </div>
            </a>
            @auth
                <div class="hidden md:flex items-center gap-1 text-sm">
                    <a href="{{ route('dashboard') }}"
                        class="px-3 py-1.5 rounded-lg transition
                            {{ request()->routeIs('dashboard')
                                ? 'bg-white/20 text-white font-medium'
                                : 'text-purple-200 hover:bg-white/10' }}">
                        Beranda
                    </a>
                    <a href="{{ route('pesanan.index') }}"
                        class="px-3 py-1.5 rounded-lg transition
                            {{ request()->routeIs('pesanan.*')
                                ? 'bg-white/20 text-white font-medium'
                                : 'text-purple-200 hover:bg-white/10' }}">
                        Pesanan
                    </a>
                    <a href="{{ route('faq.index') }}"
                        class="px-3 py-1.5 rounded-lg transition
                            {{ request()->routeIs('faq.*')
                                ? 'bg-white/20 text-white font-medium'
                                : 'text-purple-200 hover:bg-white/10' }}">
                        Bantuan
                    </a>
                </div>
            @endauth
        </div>

        <div class="flex items-center gap-3">
            @auth
                {{-- Tombol Tambah Jasa --}}
                <a href="{{ route('jasa.create') }}"
                    class="hidden sm:flex items-center gap-1.5 bg-yellow-500 hover:bg-yellow-400
                        text-white text-xs font-semibold px-4 py-2 rounded-xl shadow
                        transition transform hover:scale-105">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Jasa
                </a>

                {{-- Notifikasi --}}
                <a href="{{ route('notifikasi.index') }}" class="relative p-1.5
                    hover:bg-white/10 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @php $unread = auth()->user()->notifikasi()->where('dibaca', false)->count(); @endphp
                    @if($unread > 0)
                        <span class="absolute top-0 right-0 bg-yellow-400 text-black text-xs
                            rounded-full w-4 h-4 flex items-center justify-center font-bold
                            shadow">{{ $unread }}</span>
                    @endif
                </a>

                {{-- Avatar --}}
                <a href="{{ route('profil.edit') }}"
                    class="w-8 h-8 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-600
                        flex items-center justify-center font-bold text-sm shadow-md
                        border-2 border-yellow-300 hover:scale-105 transition transform">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </a>
            @endauth
        </div>
    </nav>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800
            px-6 py-3 text-sm flex items-center gap-2">
            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800
            px-6 py-3 text-sm flex items-center gap-2">
            <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-5a1 1 0 012 0v2a1 1 0 01-2 0v-2zm0-8a1 1 0 012 0v4a1 1 0 01-2 0V5z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <main>{{ $slot }}</main>

</body>
</html>