<x-app-layout>
    <div class="bg-purple-700 px-4 py-4 text-white flex items-center justify-between">
        <div>
            <div class="font-bold">Pesanan saya</div>
            <div class="text-xs text-purple-300">Status & riwayat</div>
        </div>
        <div class="bg-purple-600 w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm">
            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </div>
    </div>

    <div class="px-4 py-4">
        {{-- Tab Filter --}}
        <div class="flex gap-2 mb-4">
            @foreach(['semua' => 'Semua', 'menunggu' => 'Menunggu', 'selesai' => 'Selesai'] as $key => $label)
                <a href="{{ route('pesanan.index', ['filter' => $key]) }}"
                    class="px-4 py-1.5 rounded-full text-sm
                        {{ request('filter', 'semua') === $key
                            ? 'bg-purple-700 text-white'
                            : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Pesanan yang dibeli --}}
        <h3 class="font-semibold text-gray-700 text-sm mb-3">Pesanan yang saya beli</h3>

        @forelse($pesananDibeli as $p)
            <div class="bg-white rounded-xl shadow-sm mb-3 overflow-hidden">
                <div class="px-4 py-3 flex items-start justify-between gap-3">
                    <div class="flex-1">
                        <p class="font-semibold text-sm text-gray-800">
                            {{ $p->jasa->judul ?? 'Jasa dihapus' }}
                        </p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $p->jasa->user->name ?? '-' }} ·
                            Rp{{ number_format($p->harga, 0, ',', '.') }}
                        </p>
                    </div>
                    <div>
                        @if($p->status === 'menunggu')
                            <span class="text-yellow-600 bg-yellow-50 px-2 py-0.5 rounded-full text-xs">
                                ⏳ Menunggu
                            </span>
                        @elseif($p->status === 'selesai')
                            <span class="text-green-600 bg-green-50 px-2 py-0.5 rounded-full text-xs">
                                ✓ Selesai
                            </span>
                        @else
                            <span class="text-red-500 bg-red-50 px-2 py-0.5 rounded-full text-xs">
                                Dibatalkan
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Tombol aksi --}}
                <div class="px-4 pb-3 flex gap-2">
                    {{-- Tandai Selesai (kalau masih menunggu) --}}
                    @if($p->status === 'menunggu')
                        <form method="POST" action="{{ route('pesanan.selesai', $p) }}">
                            @csrf
                            <button type="submit"
                                onclick="return confirm('Tandai pesanan ini sebagai selesai?')"
                                class="bg-green-600 text-white text-xs px-3 py-1.5 rounded-lg
                                    hover:bg-green-700">
                                ✓ Tandai Selesai
                            </button>
                        </form>
                    @endif

                    {{-- Beri Rating (kalau sudah selesai dan belum dirating) --}}
                    @if($p->status === 'selesai' && !$p->ulasan)
                        <button onclick="toggleRating('rating-{{ $p->id }}')"
                            class="bg-yellow-500 text-white text-xs px-3 py-1.5 rounded-lg
                                hover:bg-yellow-600">
                            ⭐ Beri Rating
                        </button>
                    @elseif($p->status === 'selesai' && $p->ulasan)
                        <span class="text-xs text-gray-400 flex items-center gap-1">
                            ⭐ {{ $p->ulasan->rating }}/5
                            @if($p->ulasan->komentar)
                                — "{{ Str::limit($p->ulasan->komentar, 40) }}"
                            @endif
                        </span>
                    @endif
                </div>

                {{-- Form Rating (tersembunyi, muncul saat klik) --}}
                @if($p->status === 'selesai' && !$p->ulasan)
                    <div id="rating-{{ $p->id }}" class="hidden px-4 pb-4 border-t pt-3">
                        <form method="POST" action="{{ route('pesanan.rating', $p) }}">
                            @csrf
                            <p class="text-xs font-semibold text-gray-600 mb-2">Berikan rating:</p>

                            {{-- Bintang --}}
                            <div class="flex gap-1 mb-3" id="stars-{{ $p->id }}">
                                @for($i = 1; $i <= 5; $i++)
                                    <button type="button"
                                        onclick="setRating({{ $p->id }}, {{ $i }})"
                                        class="text-2xl text-gray-300 hover:text-yellow-400
                                            transition star-btn-{{ $p->id }}"
                                        data-value="{{ $i }}">
                                        ★
                                    </button>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="rating-val-{{ $p->id }}" value="">

                            {{-- Komentar opsional --}}
                            <textarea name="komentar" rows="2"
                                placeholder="Tambahkan ulasan (opsional)..."
                                class="w-full border rounded-lg px-3 py-2 text-xs outline-none
                                    focus:border-purple-500 resize-none mb-2"></textarea>

                            <div class="flex gap-2">
                                <button type="button"
                                    onclick="toggleRating('rating-{{ $p->id }}')"
                                    class="flex-1 border border-gray-300 py-2 rounded-lg text-xs
                                        text-gray-600 hover:bg-gray-50">
                                    Batal
                                </button>
                                <button type="submit" id="submit-rating-{{ $p->id }}"
                                    class="flex-1 bg-yellow-500 text-white py-2 rounded-lg text-xs
                                        hover:bg-yellow-600 disabled:opacity-50"
                                    disabled>
                                    Kirim Ulasan
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-8 text-gray-400 text-sm bg-white rounded-xl mb-6">
                Belum ada pesanan
            </div>
        @endforelse

        {{-- Jasa yang saya tawarkan --}}
        <div class="flex items-center justify-between mb-3 mt-4">
            <h3 class="font-semibold text-gray-700 text-sm">Jasa yang saya tawarkan</h3>
            <a href="{{ route('jasa.create') }}"
                class="bg-purple-700 text-white text-xs px-3 py-1.5 rounded-lg">
                + Unggah
            </a>
        </div>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-purple-50 text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="px-4 py-3 text-left">JUDUL</th>
                        <th class="px-4 py-3 text-left">KATEGORI</th>
                        <th class="px-4 py-3 text-left">HARGA</th>
                        <th class="px-4 py-3 text-left">STATUS</th>
                        <th class="px-4 py-3 text-left">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jasaSaya as $j)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium">{{ $j->judul }}</td>
                            <td class="px-4 py-3">
                                <span class="text-yellow-700 bg-yellow-50 px-2 py-0.5
                                    rounded-full text-xs">
                                    {{ $j->kategori }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                Rp{{ number_format($j->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-xs px-2 py-0.5 rounded-full
                                    {{ $j->status === 'aktif'
                                        ? 'bg-green-50 text-green-700'
                                        : ($j->status === 'pending'
                                            ? 'bg-yellow-50 text-yellow-700'
                                            : 'bg-gray-100 text-gray-500') }}">
                                    {{ ucfirst($j->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST"
                                    action="{{ route('jasa.destroy', $j) }}"
                                    onsubmit="return confirm('Hapus jasa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-500 hover:text-red-700 text-xs">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- Pesanan masuk untuk jasa ini --}}
                        @php
                            $pesananMasuk = \App\Models\Pesanan::with('pembeli')
                                ->where('jasa_id', $j->id)
                                ->latest()->get();
                        @endphp
                        @if($pesananMasuk->count() > 0)
                            @foreach($pesananMasuk as $pm)
                                <tr class="bg-purple-50 border-t">
                                    <td class="px-4 py-2 text-xs text-gray-500 pl-8" colspan="2">
                                        📥 Dipesan oleh: {{ $pm->pembeli->name }}
                                    </td>
                                    <td class="px-4 py-2 text-xs text-gray-500">
                                        Rp{{ number_format($pm->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-2">
                                        <span class="text-xs px-2 py-0.5 rounded-full
                                            {{ $pm->status === 'menunggu'
                                                ? 'bg-yellow-50 text-yellow-700'
                                                : 'bg-green-50 text-green-700' }}">
                                            {{ ucfirst($pm->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">
                                        @if($pm->status === 'menunggu')
                                            <form method="POST"
                                                action="{{ route('pesanan.selesai', $pm) }}">
                                                @csrf
                                                <button type="submit"
                                                    onclick="return confirm('Tandai selesai?')"
                                                    class="text-green-600 hover:text-green-800
                                                        text-xs border border-green-300
                                                        px-2 py-0.5 rounded">
                                                    Selesaikan
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-400 text-xs">
                                Belum ada jasa yang ditawarkan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function toggleRating(id) {
            const el = document.getElementById(id);
            el.classList.toggle('hidden');
        }

        function setRating(pesananId, value) {
            const stars = document.querySelectorAll('.star-btn-' + pesananId);
            const input = document.getElementById('rating-val-' + pesananId);
            const submitBtn = document.getElementById('submit-rating-' + pesananId);

            stars.forEach(star => {
                const starVal = parseInt(star.getAttribute('data-value'));
                star.classList.toggle('text-yellow-400', starVal <= value);
                star.classList.toggle('text-gray-300', starVal > value);
            });

            input.value = value;
            submitBtn.disabled = false;
        }
    </script>
</x-app-layout>