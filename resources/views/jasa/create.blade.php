<x-app-layout>
    <div class="bg-gradient-to-r from-purple-900 to-purple-800 px-4 py-4
        flex items-center justify-between text-white">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}"
                class="w-8 h-8 bg-white/10 rounded-xl flex items-center justify-center
                    hover:bg-white/20 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <div class="font-bold">Unggah Jasa Baru</div>
                <div class="text-purple-300 text-xs">Isi detail jasa yang akan ditawarkan</div>
            </div>
        </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 py-5">
        <form method="POST" action="{{ route('jasa.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="bg-white rounded-2xl shadow-sm border border-gray-50 p-5 mb-4">
                <h3 class="font-bold text-gray-700 mb-4 text-sm">Informasi Jasa</h3>

                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Judul Jasa
                    </label>
                    <input type="text" name="judul"
                        placeholder="Contoh: Pembuatan Website Portfolio"
                        class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                            outline-none focus:border-purple-400 transition">
                </div>

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                            Kategori
                        </label>
                        <select name="kategori"
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                                outline-none focus:border-purple-400 transition bg-white">
                            <option value="">Pilih kategori</option>
                            @foreach(['IT','Desain','Edukasi','Bisnis','Video','Lainnya'] as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                            Harga (Rp)
                        </label>
                        <input type="number" name="harga" placeholder="150000"
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                                outline-none focus:border-purple-400 transition">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                            Estimasi Waktu
                        </label>
                        <input type="text" name="estimasi_waktu" placeholder="Contoh: 3 hari"
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                                outline-none focus:border-purple-400 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                            Maks. Revisi
                        </label>
                        <select name="maks_revisi"
                            class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                                outline-none focus:border-purple-400 transition bg-white">
                            @foreach([1,2,3,5,10] as $r)
                                <option value="{{ $r }}">{{ $r }}x</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide">
                        Deskripsi Lengkap
                    </label>
                    <textarea name="deskripsi" rows="4"
                        placeholder="Jelaskan detail jasa, apa yang didapat pembeli, dan syarat..."
                        class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm
                            outline-none focus:border-purple-400 transition resize-none"></textarea>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-50 p-5 mb-4">
                <h3 class="font-bold text-gray-700 mb-4 text-sm">Portofolio / Gambar</h3>
                <label class="border-2 border-dashed border-purple-200 rounded-2xl
                    flex flex-col items-center justify-center py-10 cursor-pointer
                    hover:border-purple-400 bg-purple-50/50 transition group">
                    <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center
                        justify-center mb-3 group-hover:bg-purple-200 transition">
                        <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-gray-600">Klik atau seret gambar ke sini</p>
                    <p class="text-xs text-gray-400 mt-1">PNG, JPG — maks 5MB</p>
                    <input type="file" name="portofolio" accept="image/*" class="hidden">
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit" name="draft" value="1"
                    class="flex-1 border-2 border-gray-200 py-3 rounded-2xl text-sm
                        text-gray-600 hover:bg-gray-50 font-medium transition">
                    💾 Simpan Draft
                </button>
                <button type="submit"
                    class="flex-1 bg-gradient-to-r from-purple-700 to-purple-600
                        text-white py-3 rounded-2xl text-sm font-semibold shadow-lg
                        hover:from-purple-600 hover:to-purple-500 transition
                        transform hover:scale-[1.02]">
                    🚀 Unggah Sekarang
                </button>
            </div>
            <p class="text-center text-xs text-gray-400 mt-3 flex items-center justify-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Jasa akan diverifikasi admin dalam 1x24 jam
            </p>
        </form>
    </div>
</x-app-layout>