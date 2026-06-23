<x-app-layout>
    {{-- Header Profil --}}
    <div class="bg-gradient-to-br from-purple-900 via-purple-800 to-purple-700 px-4 py-8">
        <div class="max-w-xl mx-auto flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-yellow-400 to-yellow-600
                flex items-center justify-center font-bold text-2xl shadow-xl
                border-4 border-white/20 flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div>
                <h1 class="text-white font-bold text-lg">{{ auth()->user()->name }}</h1>
                <p class="text-purple-300 text-sm">NIM: {{ auth()->user()->nim ?? '-' }}</p>
                @if(auth()->user()->prodi)
                    <span class="inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-300
                        text-xs px-2 py-0.5 rounded-full mt-1">
                        🎓 {{ auth()->user()->prodi }} · Sem {{ auth()->user()->semester }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="max-w-xl mx-auto px-4 py-6">
        <form method="POST" action="{{ route('profil.update') }}">
            @csrf @method('PUT')

            {{-- Informasi Profil --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-50 p-5 mb-4">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 bg-purple-100 text-purple-600 rounded-lg
                        flex items-center justify-center text-xs">👤</span>
                    Informasi Profil
                </h3>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wide font-semibold">
                            Nama Lengkap
                        </label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}"
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                                outline-none focus:border-purple-400 transition">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wide font-semibold">
                            NIM
                        </label>
                        <input type="text" value="{{ auth()->user()->nim ?? '-' }}" disabled
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                                text-gray-400 bg-gray-50 cursor-not-allowed">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wide font-semibold">
                            📱 WhatsApp
                        </label>
                        <input type="text" name="whatsapp" value="{{ auth()->user()->whatsapp }}"
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                                outline-none focus:border-purple-400 transition">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wide font-semibold">
                            ✈️ Telegram
                        </label>
                        <input type="text" name="telegram" value="{{ auth()->user()->telegram }}"
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                                outline-none focus:border-purple-400 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wide font-semibold">
                        Bio Singkat
                    </label>
                    <textarea name="bio" rows="3"
                        class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                            outline-none focus:border-purple-400 transition resize-none">{{ auth()->user()->bio }}</textarea>
                </div>
            </div>

            {{-- Ubah Password --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-50 p-5 mb-4">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 bg-purple-100 text-purple-600 rounded-lg
                        flex items-center justify-center text-xs">🔒</span>
                    Ubah Password
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wide font-semibold">
                            Password Lama
                        </label>
                        <input type="password" name="current_password"
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                                outline-none focus:border-purple-400 transition">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wide font-semibold">
                            Password Baru
                        </label>
                        <input type="password" name="password"
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                                outline-none focus:border-purple-400 transition">
                    </div>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="grid grid-cols-2 gap-3 mb-3">
                <a href="{{ route('dashboard') }}"
                    class="text-center border-2 border-gray-200 py-3 rounded-xl text-sm
                        text-gray-600 hover:bg-gray-50 font-medium transition">
                    Batal
                </a>
                <button type="submit"
                    class="bg-gradient-to-r from-purple-700 to-purple-600 text-white py-3
                        rounded-xl text-sm font-semibold shadow-lg hover:from-purple-600
                        hover:to-purple-500 transition transform hover:scale-[1.02]">
                    Simpan Perubahan
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full border-2 border-red-100 text-red-500 py-3 rounded-xl
                text-sm hover:bg-red-50 font-medium transition flex items-center
                justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Keluar dari Akun
            </button>
        </form>
    </div>
</x-app-layout>