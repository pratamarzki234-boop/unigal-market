<x-admin-layout>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Moderasi Konten Jasa</h2>
            <p class="text-sm text-gray-400 mt-0.5">Review dan setujui jasa yang diunggah mahasiswa</p>
        </div>
        @if(isset($jasa) && $jasa->count() > 0)
            <span class="bg-yellow-100 text-yellow-700 text-xs px-3 py-1.5
                rounded-full font-semibold animate-pulse">
                {{ $jasa->count() }} menunggu
            </span>
        @endif
    </div>

    <div class="space-y-3">
        @forelse($jasa as $j)
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-50
                hover:shadow-md transition">
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center
                        flex-shrink-0 text-3xl shadow-sm
                        {{ $j->kategori === 'IT' ? 'bg-purple-50'
                        : ($j->kategori === 'Desain' ? 'bg-yellow-50'
                        : ($j->kategori === 'Edukasi' ? 'bg-blue-50'
                        : 'bg-green-50')) }}">
                        @if($j->kategori === 'IT') 💻
                        @elseif($j->kategori === 'Desain') 🎨
                        @elseif($j->kategori === 'Edukasi') 📚
                        @elseif($j->kategori === 'Bisnis') 📊
                        @else 🎬
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-bold text-gray-800">{{ $j->judul }}</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-5 h-5 rounded-full bg-purple-200
                                            flex items-center justify-center text-xs font-bold text-purple-700">
                                            {{ strtoupper(substr($j->user->name, 0, 1)) }}
                                        </div>
                                        <span class="text-xs text-gray-500">{{ $j->user->name }}</span>
                                    </div>
                                    <span class="text-gray-200">·</span>
                                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">
                                        {{ $j->kategori }}
                                    </span>
                                    <span class="text-gray-200">·</span>
                                    <span class="text-xs font-semibold text-purple-700">
                                        Rp{{ number_format($j->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            <span class="text-xs text-gray-300 flex-shrink-0">
                                {{ $j->created_at->diffForHumans() }}
                            </span>
                        </div>

                        @if($j->deskripsi)
                            <p class="text-xs text-gray-400 mt-2 leading-relaxed line-clamp-2">
                                {{ $j->deskripsi }}
                            </p>
                        @endif

                        <div class="flex gap-2 mt-3">
                            <form method="POST" action="{{ route('admin.moderasi.setujui', $j) }}">
                                @csrf
                                <button type="submit"
                                    class="bg-green-600 hover:bg-green-500 text-white text-xs
                                        px-5 py-2 rounded-xl transition font-semibold shadow-sm
                                        flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Setujui
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.moderasi.tolak', $j) }}">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Tolak dan hapus jasa ini?')"
                                    class="bg-white hover:bg-red-50 text-red-600 text-xs
                                        px-5 py-2 rounded-xl transition font-semibold
                                        border-2 border-red-100 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Tolak & Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-white rounded-2xl border border-gray-50">
                <div class="text-5xl mb-3">🎉</div>
                <p class="font-semibold text-gray-600">Semua jasa sudah dimoderasi!</p>
                <p class="text-xs text-gray-400 mt-1">Tidak ada konten yang menunggu persetujuan</p>
            </div>
        @endforelse
    </div>
</x-admin-layout>