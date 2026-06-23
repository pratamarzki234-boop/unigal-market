<x-app-layout>
    <div class="bg-gradient-to-r from-purple-900 to-purple-800 px-4 py-5
        flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-yellow-500 rounded-xl flex items-center
                justify-center text-lg shadow">🔔</div>
            <div>
                <div class="font-bold text-white">Notifikasi</div>
                <div class="text-purple-300 text-xs">
                    {{ $notifikasi->where('dibaca', false)->count() }} belum dibaca
                </div>
            </div>
        </div>
        @if($notifikasi->count() > 0)
            <form method="POST" action="{{ route('notifikasi.tandaiSemua') }}">
                @csrf
                <button type="submit"
                    class="text-yellow-300 text-xs hover:text-yellow-200 border border-yellow-500/30
                        px-3 py-1.5 rounded-lg hover:bg-yellow-500/10 transition">
                    Tandai semua dibaca
                </button>
            </form>
        @endif
    </div>

    <div class="max-w-2xl mx-auto">
        @forelse($notifikasi as $n)
            <div class="flex items-start gap-3 px-4 py-4 border-b border-gray-50
                {{ $n->dibaca ? 'bg-white' : 'bg-purple-50' }} hover:bg-gray-50 transition">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center
                    flex-shrink-0 text-lg shadow-sm
                    {{ $n->tipe === 'order' ? 'bg-purple-100'
                    : ($n->tipe === 'moderation' ? 'bg-green-100'
                    : ($n->tipe === 'review' ? 'bg-yellow-100'
                    : 'bg-blue-100')) }}">
                    @if($n->tipe === 'order') 🛒
                    @elseif($n->tipe === 'moderation') 🛡
                    @elseif($n->tipe === 'review') ⭐
                    @else 💬
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-800 leading-relaxed">{!! $n->pesan !!}</p>
                    <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $n->created_at->diffForHumans() }}
                    </p>
                </div>
                @if(!$n->dibaca)
                    <div class="w-2.5 h-2.5 bg-yellow-400 rounded-full mt-1.5
                        flex-shrink-0 shadow-sm"></div>
                @endif
            </div>
        @empty
            <div class="text-center py-20 text-gray-400">
                <div class="text-5xl mb-3">🔔</div>
                <p class="font-medium text-gray-500">Belum ada notifikasi</p>
                <p class="text-xs mt-1">Aktivitas kamu akan muncul di sini</p>
            </div>
        @endforelse
    </div>
</x-app-layout>