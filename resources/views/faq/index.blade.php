<x-app-layout>
    <div class="bg-gradient-to-r from-purple-900 to-purple-800 px-4 py-5">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-yellow-500 rounded-xl flex items-center
                justify-center shadow">
                <img src="{{ asset('images/logo-unigal.png') }}"
                    alt="" class="w-6 h-6 object-contain">
            </div>
            <div>
                <div class="font-bold text-white">Pusat Bantuan</div>
                <div class="text-purple-300 text-xs">Panduan & FAQ JasaKampus</div>
            </div>
        </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 py-5">
        {{-- Banner --}}
        <div class="bg-purple-50 border border-purple-100 rounded-2xl px-4 py-4 mb-6
            flex gap-3 items-start">
            <img src="{{ asset('images/logo-unigal.png') }}"
                alt="" class="w-10 h-10 object-contain flex-shrink-0 opacity-80">
            <div>
                <p class="text-sm font-semibold text-purple-800">
                    Selamat datang di JasaKampus UNIGAL
                </p>
                <p class="text-xs text-purple-600 mt-0.5 leading-relaxed">
                    Platform khusus mahasiswa Universitas Galuh Ciamis untuk saling bertukar jasa.
                    Temukan jawaban atas pertanyaan umum di bawah ini.
                </p>
            </div>
        </div>

        <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
            <span class="w-1 h-4 bg-purple-600 rounded-full"></span>
            Pertanyaan Umum
        </h3>

        <div class="space-y-2 mb-6">
            @forelse($faqs as $index => $faq)
                <div x-data="{ open: false }"
                    class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-50
                        hover:shadow-md transition">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-5 py-4
                            text-left hover:bg-gray-50/50 transition">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 bg-purple-100 text-purple-600 rounded-lg
                                flex items-center justify-center text-xs font-bold flex-shrink-0">
                                {{ $index + 1 }}
                            </span>
                            <span class="text-sm font-medium text-gray-800">
                                {{ $faq->pertanyaan }}
                            </span>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0 ml-2 transition-transform"
                            :class="{ 'rotate-180': open }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="px-5 pb-4 border-t border-gray-50">
                        <p class="text-sm text-gray-600 leading-relaxed pt-3">
                            {{ $faq->jawaban }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="text-center py-10 text-gray-400 bg-white rounded-2xl border">
                    Belum ada FAQ tersedia
                </div>
            @endforelse
        </div>

        {{-- Kontak Admin --}}
        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100/50 border border-yellow-200
            rounded-2xl px-5 py-4 flex gap-3 items-start">
            <div class="w-9 h-9 bg-yellow-400 rounded-xl flex items-center justify-center
                text-lg flex-shrink-0 shadow-sm">💬</div>
            <div>
                <p class="text-sm font-semibold text-yellow-800">Masih ada pertanyaan?</p>
                <p class="text-xs text-yellow-700 mt-0.5">
                    Hubungi admin melalui email:
                </p>
                <a href="mailto:admin@jasakampus.unigal.ac.id"
                    class="text-xs font-semibold text-yellow-700 underline hover:text-yellow-800">
                    admin@jasakampus.unigal.ac.id
                </a>
            </div>
        </div>
    </div>
</x-app-layout>