<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel — JasaKampus' }}</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen bg-gray-100">

    {{-- Sidebar --}}
    <aside class="w-52 bg-gradient-to-b from-purple-900 via-purple-800 to-purple-900
        text-white flex flex-col justify-between min-h-screen shadow-xl">
        <div>
            {{-- Logo --}}
            <div class="px-5 py-5 border-b border-white/10 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/10 p-1 flex items-center justify-center">
                    <img src="{{ asset('images/logo-unigal.png') }}"
                        alt="Logo UNIGAL" class="w-full h-full object-contain">
                </div>
                <div>
                    <div class="font-bold text-sm">Admin Panel</div>
                    <div class="text-xs text-purple-300">JasaKampus UNIGAL</div>
                </div>
            </div>

            {{-- Menu --}}
            <nav class="flex flex-col mt-3 px-3 gap-1 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition
                        {{ request()->routeIs('admin.dashboard')
                            ? 'bg-white/20 text-white font-semibold'
                            : 'text-purple-200 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition
                        {{ request()->routeIs('admin.users.*')
                            ? 'bg-white/20 text-white font-semibold'
                            : 'text-purple-200 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a4 4 0 00-5-5M9 20H4v-2a4 4 0 015-5m4-4a4 4 0 110-8 4 4 0 010 8z"/>
                    </svg>
                    Kelola User
                </a>
                <a href="{{ route('admin.moderasi.index') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition
                        {{ request()->routeIs('admin.moderasi.*')
                            ? 'bg-white/20 text-white font-semibold'
                            : 'text-purple-200 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Moderasi
                </a>
                <a href="{{ route('admin.faq.index') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition
                        {{ request()->routeIs('admin.faq.*')
                            ? 'bg-white/20 text-white font-semibold'
                            : 'text-purple-200 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093M12 21h.01"/>
                    </svg>
                    FAQ
                </a>
            </nav>
        </div>

        {{-- Profil Admin + Logout --}}
        <div class="px-4 py-4 border-t border-white/10">
            <div class="flex items-center gap-2.5 mb-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-600
                    flex items-center justify-center font-bold text-xs shadow">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-semibold text-sm truncate">{{ auth()->user()->name }}</div>
                    <div class="text-purple-300 text-xs">Administrator</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 text-xs text-purple-300
                        hover:text-white hover:bg-white/10 rounded-lg px-3 py-2 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Keluar dari akun
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <div class="flex-1 relative overflow-hidden">
        <img src="{{ asset('images/logo-unigal.png') }}" alt=""
            class="pointer-events-none select-none fixed top-1/2
                left-[calc(50%+104px)] -translate-x-1/2 -translate-y-1/2
                w-[500px] h-[500px] object-contain opacity-[0.04] z-0">
        <div class="relative z-10 p-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800
                    px-4 py-2.5 rounded-xl mb-4 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800
                    px-4 py-2.5 rounded-xl mb-4 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-5a1 1 0 012 0v2a1 1 0 01-2 0v-2zm0-8a1 1 0 012 0v4a1 1 0 01-2 0V5z"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif
            {{ $slot }}
        </div>
    </div>

</body>
</html>