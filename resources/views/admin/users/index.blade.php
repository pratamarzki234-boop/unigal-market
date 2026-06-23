<x-admin-layout>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Kelola Akun Mahasiswa</h2>
            <p class="text-sm text-gray-400 mt-0.5">Manajemen status akun pengguna</p>
        </div>
        <span class="bg-purple-100 text-purple-700 text-xs px-3 py-1.5
            rounded-full font-semibold">
            {{ $users->count() }} mahasiswa
        </span>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-50 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gradient-to-r from-purple-50 to-purple-100/50">
                <tr>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">NIM</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Jasa</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-purple-400
                                    to-purple-600 flex items-center justify-center text-white
                                    font-bold text-xs flex-shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->prodi ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-gray-500 font-mono text-xs">
                            {{ $user->nim ?? '-' }}
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="bg-purple-50 text-purple-700 text-xs px-2 py-0.5 rounded-full font-medium">
                                {{ $user->jasa_count }} jasa
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="text-xs px-2.5 py-1 rounded-full font-medium
                                {{ $user->status === 'aktif'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-red-100 text-red-600' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                @csrf
                                <button type="submit"
                                    class="text-xs px-3 py-1.5 rounded-xl font-medium transition
                                        {{ $user->status === 'aktif'
                                            ? 'bg-red-50 text-red-600 hover:bg-red-100 border border-red-100'
                                            : 'bg-green-50 text-green-700 hover:bg-green-100 border border-green-100' }}">
                                    {{ $user->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-gray-400">
                            <div class="text-3xl mb-2">👥</div>
                            <p>Belum ada data mahasiswa</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>