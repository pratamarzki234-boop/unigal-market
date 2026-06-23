<x-admin-layout>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Kelola FAQ</h2>
            <p class="text-sm text-gray-400 mt-0.5">Tambah dan hapus pertanyaan umum</p>
        </div>
        <button onclick="document.getElementById('modal-tambah').classList.remove('hidden')"
            class="bg-gradient-to-r from-purple-700 to-purple-600 text-white text-sm
                px-5 py-2 rounded-xl hover:from-purple-600 hover:to-purple-500
                transition shadow-lg font-semibold flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah FAQ
        </button>
    </div>

    <div class="space-y-3">
        @forelse($faqs as $index => $faq)
            <div class="bg-white rounded-2xl px-5 py-4 shadow-sm border border-gray-50
                hover:shadow-md transition">
                <div class="flex items-start gap-4">
                    <span class="w-8 h-8 bg-purple-100 text-purple-600 rounded-xl
                        flex items-center justify-center text-sm font-bold flex-shrink-0 mt-0.5">
                        {{ $index + 1 }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-sm text-gray-800">{{ $faq->pertanyaan }}</p>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed line-clamp-2">
                            {{ $faq->jawaban }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('admin.faq.destroy', $faq) }}"
                        onsubmit="return confirm('Hapus FAQ ini?')" class="flex-shrink-0">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="w-8 h-8 bg-red-50 hover:bg-red-100 text-red-500
                                rounded-xl flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-12 bg-white rounded-2xl border border-gray-50">
                <div class="text-4xl mb-2">❓</div>
                <p class="font-medium text-gray-500">Belum ada FAQ</p>
                <p class="text-xs text-gray-400 mt-1">Klik Tambah FAQ untuk memulai</p>
            </div>
        @endforelse
    </div>

    {{-- Modal Tambah --}}
    <div id="modal-tambah" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm
        flex items-center justify-center z-50 px-4">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-bold text-gray-800">Tambah FAQ Baru</h3>
                <button onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                    class="w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-xl
                        flex items-center justify-center transition text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.faq.store') }}" class="px-6 py-5">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Pertanyaan
                    </label>
                    <input type="text" name="pertanyaan"
                        placeholder="Masukkan pertanyaan..."
                        class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                            outline-none focus:border-purple-400 transition">
                </div>
                <div class="mb-5">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Jawaban
                    </label>
                    <textarea name="jawaban" rows="4"
                        placeholder="Tulis jawaban yang jelas dan mudah dipahami..."
                        class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                            outline-none focus:border-purple-400 transition resize-none"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="button"
                        onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                        class="flex-1 border-2 border-gray-200 py-2.5 rounded-xl text-sm
                            text-gray-600 hover:bg-gray-50 font-medium transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 bg-gradient-to-r from-purple-700 to-purple-600 text-white
                            py-2.5 rounded-xl text-sm font-semibold shadow hover:from-purple-600
                            hover:to-purple-500 transition">
                        Simpan FAQ
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>