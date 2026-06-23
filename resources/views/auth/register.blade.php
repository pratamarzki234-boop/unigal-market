<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — JasaKampus</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-purple-800 to-purple-900
    flex items-center justify-center px-4 py-8">

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-32 -right-32 w-96 h-96 bg-purple-600 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-yellow-500 rounded-full opacity-10 blur-3xl"></div>
    </div>

    <div class="w-full max-w-sm relative z-10">
        {{-- Header --}}
        <div class="bg-white/10 backdrop-blur-sm rounded-t-2xl px-6 py-6
            text-center text-white border border-white/20">
            <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur p-2
                flex items-center justify-center mx-auto mb-3 shadow-xl">
                <img src="{{ asset('images/logo-unigal.png') }}"
                    alt="Logo UNIGAL" class="w-full h-full object-contain">
            </div>
            <div class="font-bold text-lg tracking-wide">Daftar Mahasiswa</div>
            <div class="text-purple-200 text-sm mt-0.5">JasaKampus UNIGAL</div>
        </div>

        <div class="bg-white rounded-b-2xl px-6 py-6 shadow-2xl">
            @if($errors->any())
                <div class="bg-red-50 border border-red-100 text-red-600 text-xs
                    rounded-xl px-3 py-2.5 mb-4">
                    <ul class="space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li class="flex items-center gap-1.5">
                                <span class="w-1 h-1 bg-red-500 rounded-full"></span>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- NIM --}}
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        NIM
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl
                        px-3 py-2.5 gap-2 focus-within:border-purple-400 transition">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                        </svg>
                        <input type="text" name="nim" placeholder="Masukkan NIM aktif"
                            value="{{ old('nim') }}"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                    <p class="text-xs text-purple-500 mt-1 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"/>
                        </svg>
                        NIM divalidasi otomatis dari SIAKAD UNIGAL
                    </p>
                </div>

                {{-- Nama --}}
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Nama Lengkap
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl
                        px-3 py-2.5 gap-2 focus-within:border-purple-400 transition">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <input type="text" name="name" placeholder="Sesuai KTM/KTP"
                            value="{{ old('name') }}"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                </div>

                {{-- Fakultas & Semester --}}
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                            Fakultas
                        </label>
                        <select name="fakultas"
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5
                                text-sm outline-none focus:border-purple-400 transition bg-white">
                            <option value="">-- Pilih --</option>
                            @foreach(['Teknik','Ekonomi','Hukum','FKIP','Pertanian'] as $f)
                                <option value="{{ $f }}" {{ old('fakultas') === $f ? 'selected' : '' }}>
                                    {{ $f }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                            Semester
                        </label>
                        <select name="semester"
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5
                                text-sm outline-none focus:border-purple-400 transition bg-white">
                            @for($i = 1; $i <= 14; $i++)
                                <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>

                {{-- Prodi --}}
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Program Studi
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl
                        px-3 py-2.5 gap-2 focus-within:border-purple-400 transition">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                        <input type="text" name="prodi" placeholder="Contoh: Teknik Informatika"
                            value="{{ old('prodi') }}"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Email
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl
                        px-3 py-2.5 gap-2 focus-within:border-purple-400 transition">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <input type="email" name="email" placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                </div>

                {{-- WhatsApp --}}
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        WhatsApp
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl
                        px-3 py-2.5 gap-2 focus-within:border-purple-400 transition">
                        <span class="text-gray-300 text-sm">📱</span>
                        <input type="text" name="whatsapp" placeholder="+62 8xx-xxxx-xxxx"
                            value="{{ old('whatsapp') }}"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                </div>

                {{-- Telegram --}}
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Telegram <span class="text-gray-300 font-normal normal-case">(opsional)</span>
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl
                        px-3 py-2.5 gap-2 focus-within:border-purple-400 transition">
                        <span class="text-gray-300 text-sm">✈️</span>
                        <input type="text" name="telegram" placeholder="@username_telegram"
                            value="{{ old('telegram') }}"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Password
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl
                        px-3 py-2.5 gap-2 focus-within:border-purple-400 transition">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input type="password" name="password" placeholder="Min. 8 karakter"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-5">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Ulangi Password
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl
                        px-3 py-2.5 gap-2 focus-within:border-purple-400 transition">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input type="password" name="password_confirmation"
                            placeholder="Ulangi password Anda"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-purple-700 to-purple-600
                        hover:from-purple-600 hover:to-purple-500 text-white py-3
                        rounded-xl font-semibold text-sm shadow-lg transition
                        transform hover:scale-[1.02]">
                    Daftar sekarang →
                </button>
            </form>

            <p class="text-center text-xs text-gray-400 mt-4">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:underline">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
</body>
</html>