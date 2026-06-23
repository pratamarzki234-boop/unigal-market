<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — JasaKampus</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-purple-800 to-purple-900
    flex items-center justify-center px-4 py-8">

    {{-- Background dekorasi --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-32 -right-32 w-96 h-96 bg-purple-600 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-yellow-500 rounded-full opacity-10 blur-3xl"></div>
    </div>

    <div class="w-full max-w-sm relative z-10">
        {{-- Header --}}
        <div class="bg-white/10 backdrop-blur-sm rounded-t-2xl px-6 py-8
            text-center text-white border border-white/20">
            <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur p-2
                flex items-center justify-center mx-auto mb-3 shadow-xl">
                <img src="{{ asset('images/logo-unigal.png') }}"
                    alt="Logo UNIGAL" class="w-full h-full object-contain">
            </div>
            <div class="font-bold text-lg tracking-wide">JasaKampus UNIGAL</div>
            <div class="text-purple-200 text-sm mt-0.5">Platform jasa antar mahasiswa</div>
        </div>

        {{-- Tab --}}
        <div class="bg-white flex border-b border-gray-100">
            <button type="button" id="tab-mahasiswa" onclick="switchTab('mahasiswa')"
                class="flex-1 py-3 text-sm font-semibold text-center
                    border-b-2 border-purple-700 text-purple-700">
                🎓 Mahasiswa
            </button>
            <button type="button" id="tab-admin" onclick="switchTab('admin')"
                class="flex-1 py-3 text-sm font-medium text-center
                    text-gray-400 hover:text-purple-700 transition">
                🛡 Admin
            </button>
        </div>

        {{-- Form Mahasiswa --}}
        <div id="form-mahasiswa" class="bg-white rounded-b-2xl px-6 py-6 shadow-2xl">
            <div class="flex items-center gap-2 bg-purple-50 border border-purple-100
                rounded-xl px-3 py-2 mb-5">
                <img src="{{ asset('images/logo-unigal.png') }}"
                    alt="" class="w-5 h-5 object-contain opacity-60">
                <span class="text-xs text-purple-700 font-medium">Universitas Galuh Ciamis</span>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="hidden" name="role" value="mahasiswa">

                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        NIM Mahasiswa
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl px-3 py-2.5 gap-2
                        focus-within:border-purple-400 transition">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                        </svg>
                        <input type="text" name="nim" placeholder="221100042"
                            value="{{ old('nim') }}"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                </div>

                <div class="mb-2">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Password
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl px-3 py-2.5 gap-2
                        focus-within:border-purple-400 transition">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input type="password" name="password" placeholder="••••••••"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                </div>

                <div class="text-right mb-5">
                    <a href="#" class="text-xs text-purple-500 hover:text-purple-700">Lupa password?</a>
                </div>

                @if($errors->any())
                    <div class="bg-red-50 border border-red-100 text-red-600 text-xs
                        rounded-xl px-3 py-2.5 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-5a1 1 0 012 0v2a1 1 0 01-2 0v-2zm0-8a1 1 0 012 0v4a1 1 0 01-2 0V5z"/>
                        </svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <button type="submit"
                    class="w-full bg-gradient-to-r from-purple-700 to-purple-600
                        hover:from-purple-600 hover:to-purple-500 text-white py-3
                        rounded-xl font-semibold text-sm shadow-lg transition
                        transform hover:scale-[1.02]">
                    Masuk ke JasaKampus →
                </button>
            </form>

            <p class="text-center text-xs text-gray-400 mt-5">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-purple-600 font-semibold hover:underline">
                    Daftar sekarang
                </a>
            </p>
        </div>

        {{-- Form Admin --}}
        <div id="form-admin" class="bg-white rounded-b-2xl px-6 py-6 shadow-2xl hidden">
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 text-xs
                rounded-xl px-3 py-2.5 mb-5 flex items-start gap-2">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"/>
                </svg>
                Akses admin hanya untuk pengelola platform yang telah diotorisasi.
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="hidden" name="role" value="admin">

                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Email Admin
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl px-3 py-2.5 gap-2
                        focus-within:border-yellow-400 transition">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <input type="email" name="email" placeholder="admin@unigal.ac.id"
                            value="{{ old('email') }}"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                </div>

                <div class="mb-2">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Password
                    </label>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl px-3 py-2.5 gap-2
                        focus-within:border-yellow-400 transition">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input type="password" name="password" placeholder="••••••••"
                            class="flex-1 text-sm outline-none bg-transparent">
                    </div>
                </div>

                <div class="text-right mb-5">
                    <a href="#" class="text-xs text-yellow-600 hover:text-yellow-700">Lupa password?</a>
                </div>

                @if($errors->any())
                    <div class="bg-red-50 border border-red-100 text-red-600 text-xs
                        rounded-xl px-3 py-2.5 mb-4">
                        {{ $errors->first() }}
                    </div>
                @endif

                <button type="submit"
                    class="w-full bg-gradient-to-r from-yellow-500 to-yellow-400
                        hover:from-yellow-400 hover:to-yellow-300 text-white py-3
                        rounded-xl font-semibold text-sm shadow-lg transition
                        transform hover:scale-[1.02]">
                    Masuk sebagai Admin →
                </button>
            </form>
        </div>
    </div>

<script>
function switchTab(tab) {
    const mhs = document.getElementById('form-mahasiswa');
    const adm = document.getElementById('form-admin');
    const tMhs = document.getElementById('tab-mahasiswa');
    const tAdm = document.getElementById('tab-admin');
    if (tab === 'mahasiswa') {
        mhs.classList.remove('hidden'); adm.classList.add('hidden');
        tMhs.classList.add('border-b-2','border-purple-700','text-purple-700','font-semibold');
        tMhs.classList.remove('text-gray-400');
        tAdm.classList.remove('border-b-2','border-purple-700','text-purple-700','font-semibold');
        tAdm.classList.add('text-gray-400');
    } else {
        adm.classList.remove('hidden'); mhs.classList.add('hidden');
        tAdm.classList.add('border-b-2','border-purple-700','text-purple-700','font-semibold');
        tAdm.classList.remove('text-gray-400');
        tMhs.classList.remove('border-b-2','border-purple-700','text-purple-700','font-semibold');
        tMhs.classList.add('text-gray-400');
    }
}
</script>
</body>
</html>