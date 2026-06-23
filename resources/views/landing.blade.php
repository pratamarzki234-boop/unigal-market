<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JasaKampus UNIGAL</title>
    @vite('resources/css/app.css')
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.8); }
            to   { opacity: 1; transform: scale(1); }
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        @keyframes slideOut {
            from { opacity: 1; transform: translateY(0); }
            to   { opacity: 0; transform: translateY(-20px); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.5; }
        }

        .animate-fade-in-up   { animation: fadeInUp 0.8s ease forwards; }
        .animate-fade-in      { animation: fadeIn 1s ease forwards; }
        .animate-scale-in     { animation: scaleIn 0.6s ease forwards; }
        .animate-spin-slow    { animation: spin 1.2s linear infinite; }
        .animate-pulse-slow   { animation: pulse 1.5s ease-in-out infinite; }

        .delay-200  { animation-delay: 0.2s; opacity: 0; }
        .delay-400  { animation-delay: 0.4s; opacity: 0; }
        .delay-600  { animation-delay: 0.6s; opacity: 0; }
        .delay-800  { animation-delay: 0.8s; opacity: 0; }
        .delay-1000 { animation-delay: 1.0s; opacity: 0; }

        /* Loading screen */
        #loading-screen {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 50;
            background: linear-gradient(135deg, #4C1D95, #5B21B6, #6D28D9);
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        #loading-screen.show {
            display: flex;
            animation: fadeIn 0.4s ease forwards;
        }
        #loading-screen.hide {
            animation: slideOut 0.5s ease forwards;
        }

        /* Progress bar */
        #progress-bar {
            width: 0%;
            transition: width 0.1s linear;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-900 via-purple-800 to-purple-900 min-h-screen overflow-hidden">

    {{-- ===================== --}}
    {{-- LANDING PAGE SECTION  --}}
    {{-- ===================== --}}
    <div id="landing-page" class="min-h-screen flex flex-col">

        {{-- Dekorasi background --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-20 -right-20 w-96 h-96 bg-purple-600 rounded-full opacity-20 blur-3xl"></div>
            <div class="absolute -bottom-20 -left-20 w-96 h-96 bg-yellow-500 rounded-full opacity-10 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-purple-700 rounded-full opacity-10 blur-3xl"></div>
        </div>

        {{-- Logo UNIGAL watermark --}}
        @if(file_exists(public_path('images/logo-unigal.png')))
            <img src="{{ asset('images/logo-unigal.png') }}" alt=""
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2
                    w-96 h-96 object-contain opacity-5 pointer-events-none select-none">
        @endif

        {{-- Navbar tipis --}}
        <nav class="relative z-10 flex items-center justify-between px-8 py-5
            animate-fade-in">
            <div class="flex items-center gap-3">
                @if(file_exists(public_path('images/logo-unigal.png')))
                    <div class="bg-white p-1.5 rounded-lg">
                        <img src="{{ asset('images/logo-unigal.png') }}"
                            alt="Logo UNIGAL" class="w-7 h-7 object-contain">
                    </div>
                @else
                    <div class="bg-yellow-500 p-2 rounded-lg">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/>
                        </svg>
                    </div>
                @endif
                <div>
                    <div class="font-bold text-white text-sm">JasaKampus</div>
                    <div class="text-purple-300 text-xs">UNIGAL Ciamis</div>
                </div>
            </div>
            <a href="{{ route('login') }}"
                class="text-white text-sm border border-purple-400 px-4 py-2 rounded-lg
                    hover:bg-purple-700 transition">
                Masuk
            </a>
        </nav>

        {{-- Konten utama --}}
        <div class="relative z-10 flex-1 flex flex-col items-center justify-center px-6 text-center">

            {{-- Badge --}}
            <div class="animate-fade-in-up delay-200 bg-purple-700 border border-purple-500
                text-purple-200 text-xs px-4 py-1.5 rounded-full mb-6 inline-flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full animate-pulse-slow"></span>
                Platform Jasa Mahasiswa UNIGAL
            </div>

            {{-- Judul --}}
            <h1 class="animate-fade-in-up delay-400 text-4xl md:text-6xl font-bold text-white leading-tight mb-4">
                Temukan Jasa<br>
                <span class="text-yellow-400">Terbaik</span> di Kampus
            </h1>

            {{-- Deskripsi --}}
            <p class="animate-fade-in-up delay-600 text-purple-200 text-base md:text-lg max-w-md mb-10">
                JasaKampus menghubungkan mahasiswa UNIGAL sebagai penyedia dan pembeli jasa
                — dari desain, IT, edukasi, hingga bisnis.
            </p>

            {{-- CTA Buttons --}}
            <div class="animate-fade-in-up delay-800 flex gap-3 flex-wrap justify-center">
                <button onclick="goToLogin()"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold
                        px-8 py-3 rounded-xl text-sm shadow-lg transition transform hover:scale-105">
                    Mulai Sekarang →
                </button>
                <a href="{{ route('register') }}"
                    class="border border-purple-400 text-white hover:bg-purple-700
                        px-8 py-3 rounded-xl text-sm transition">
                    Daftar Gratis
                </a>
            </div>

            {{-- Statistik kecil --}}
            <div class="animate-fade-in-up delay-1000 flex gap-8 mt-12">
                <div class="text-center">
                    <div class="text-2xl font-bold text-white">100%</div>
                    <div class="text-purple-300 text-xs">Gratis</div>
                </div>
                <div class="w-px bg-purple-600"></div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-white">UNIGAL</div>
                    <div class="text-purple-300 text-xs">Eksklusif</div>
                </div>
                <div class="w-px bg-purple-600"></div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-white">Aman</div>
                    <div class="text-purple-300 text-xs">Terverifikasi</div>
                </div>
            </div>
        </div>

        {{-- Footer kecil --}}
        <div class="relative z-10 text-center py-4 text-purple-400 text-xs animate-fade-in">
            © 2025 JasaKampus UNIGAL · Universitas Galuh Ciamis
        </div>
    </div>

    {{-- ===================== --}}
    {{-- LOADING SCREEN        --}}
    {{-- ===================== --}}
    <div id="loading-screen">
        {{-- Logo --}}
        <div class="mb-8 text-center">
            @if(file_exists(public_path('images/logo-unigal.png')))
                <div class="bg-white p-4 rounded-2xl w-20 h-20 mx-auto mb-4 flex items-center justify-center shadow-xl">
                    <img src="{{ asset('images/logo-unigal.png') }}" alt="Logo UNIGAL"
                        class="w-14 h-14 object-contain">
                </div>
            @else
                <div class="bg-yellow-500 p-4 rounded-2xl w-20 h-20 mx-auto mb-4 flex items-center justify-center shadow-xl">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/>
                    </svg>
                </div>
            @endif
            <div class="text-white font-bold text-xl">JasaKampus</div>
            <div class="text-purple-300 text-sm">UNIGAL Ciamis</div>
        </div>

        {{-- Spinner --}}
        <div class="relative w-16 h-16 mb-6">
            <div class="absolute inset-0 border-4 border-purple-600 rounded-full"></div>
            <div class="absolute inset-0 border-4 border-transparent border-t-yellow-400
                rounded-full animate-spin-slow"></div>
        </div>

        {{-- Progress bar --}}
        <div class="w-48 bg-purple-700 rounded-full h-1 mb-4 overflow-hidden">
            <div id="progress-bar" class="h-full bg-yellow-400 rounded-full"></div>
        </div>

        {{-- Teks loading --}}
        <p id="loading-text" class="text-purple-300 text-sm animate-pulse-slow">
            Menyiapkan JasaKampus...
        </p>
    </div>

    <script>
        const loginUrl = "{{ route('login') }}";

        const loadingMessages = [
            'Menyiapkan JasaKampus...',
            'Memuat data platform...',
            'Menghubungkan ke UNIGAL...',
            'Hampir selesai...',
        ];

        function goToLogin() {
            const loading = document.getElementById('loading-screen');
            const progressBar = document.getElementById('progress-bar');
            const loadingText = document.getElementById('loading-text');

            loading.classList.add('show');

            let progress = 0;
            let msgIndex = 0;

            const interval = setInterval(() => {
                progress += Math.random() * 15 + 5;
                if (progress > 100) progress = 100;

                progressBar.style.width = progress + '%';

                // Ganti teks loading
                const newIndex = Math.floor((progress / 100) * loadingMessages.length);
                if (newIndex !== msgIndex && newIndex < loadingMessages.length) {
                    msgIndex = newIndex;
                    loadingText.textContent = loadingMessages[msgIndex];
                }

                if (progress >= 100) {
                    clearInterval(interval);
                    loadingText.textContent = 'Selesai!';

                    setTimeout(() => {
                        loading.classList.add('hide');
                        setTimeout(() => {
                            window.location.href = loginUrl;
                        }, 500);
                    }, 400);
                }
            }, 150);
        }
    </script>
</body>
</html>