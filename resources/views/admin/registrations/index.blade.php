<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-100 leading-tight">
                @if ($status === 'pending')
                    Pendaftar
                @elseif ($status === 'verified')
                    Terverifikasi
                @elseif ($status === 'expired')
                    Expired
                @else
                    Tertolak
                @endif
            </h2>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.registrations.index', ['status' => 'pending']) }}" class="px-3 py-2 rounded-lg text-sm border {{ $status === 'pending' ? 'bg-yellow-400 text-black border-yellow-400' : 'bg-slate-900 text-gray-200 border-white/10 hover:bg-white/5' }}">
                    Pending
                </a>
                <a href="{{ route('admin.registrations.index', ['status' => 'verified']) }}" class="px-3 py-2 rounded-lg text-sm border {{ $status === 'verified' ? 'bg-yellow-400 text-black border-yellow-400' : 'bg-slate-900 text-gray-200 border-white/10 hover:bg-white/5' }}">
                    Terverifikasi
                </a>
                <a href="{{ route('admin.registrations.index', ['status' => 'rejected']) }}" class="px-3 py-2 rounded-lg text-sm border {{ $status === 'rejected' ? 'bg-yellow-400 text-black border-yellow-400' : 'bg-slate-900 text-gray-200 border-white/10 hover:bg-white/5' }}">
                    Tertolak
                </a>
                <a href="{{ route('admin.registrations.index', ['status' => 'expired']) }}" class="px-3 py-2 rounded-lg text-sm border {{ $status === 'expired' ? 'bg-yellow-400 text-black border-yellow-400' : 'bg-slate-900 text-gray-200 border-white/10 hover:bg-white/5' }}">
                    Expired
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-xl border border-green-200 dark:border-green-900/50 bg-green-50 dark:bg-green-900/20 p-4 text-sm text-green-800 dark:text-green-200">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-slate-900 shadow-sm sm:rounded-lg border border-white/10 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-950 text-gray-200">
                            <tr>
                                <th class="text-left font-semibold px-4 py-3">Kode</th>
                                <th class="text-left font-semibold px-4 py-3">NIK</th>
                                <th class="text-left font-semibold px-4 py-3">Nama</th>
                                <th class="text-left font-semibold px-4 py-3">Plat</th>
                                <th class="text-left font-semibold px-4 py-3">Kendaraan</th>
                                <th class="text-left font-semibold px-4 py-3">Daftar</th>
                                <th class="text-left font-semibold px-4 py-3">Expired</th>
                                <th class="text-right font-semibold px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($registrations as $r)
                                <tr class="hover:bg-white/5">
                                    <td class="px-4 py-3 font-semibold text-gray-100">{{ $r->registration_code }}</td>
                                    <td class="px-4 py-3 text-gray-200">{{ $r->nik }}</td>
                                    <td class="px-4 py-3 text-gray-200">{{ $r->nama }}</td>
                                    <td class="px-4 py-3 text-gray-200">{{ $r->nomor_plat }}</td>
                                    <td class="px-4 py-3 text-gray-200">{{ $r->merk_kendaraan }} ({{ $r->tahun_kendaraan }})</td>
                                    <td class="px-4 py-3 text-gray-200">{{ $r->created_at->format('d-m-Y H:i') }}</td>
                                    <td class="px-4 py-3 text-gray-200">{{ optional($r->expires_at)->format('d-m-Y H:i') ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('admin.registrations.show', $r) }}"
                                                class="px-3 py-2 rounded-lg text-sm border border-white/10 text-gray-200 hover:bg-white/5"
                                            >
                                                Detail
                                            </a>

                                            <a
                                                href="{{ route('admin.registrations.download', $r) }}"
                                                class="px-3 py-2 rounded-lg text-sm border border-white/10 text-gray-200 hover:bg-white/5"
                                            >
                                                Download
                                            </a>

                                            @if ($status === 'pending')
                                                <form method="POST" action="{{ route('admin.registrations.verify', $r) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="px-3 py-2 rounded-lg text-sm font-semibold bg-yellow-400 text-black hover:bg-yellow-300">
                                                        ACC
                                                    </button>
                                                </form>

                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.registrations.reject', $r) }}"
                                                    onsubmit="const reason = prompt('Alasan penolakan (wajib diisi):'); if (!reason || !reason.trim()) return false; this.querySelector('input[name=rejection_reason]').value = reason.trim(); return true;"
                                                >
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="rejection_reason" value="" />
                                                    <button class="px-3 py-2 rounded-lg text-sm border border-red-500/30 text-red-300 hover:bg-red-500/10">
                                                        Tolak
                                                    </button>
                                                </form>
                                            @elseif ($status === 'expired')
                                                <form method="POST" action="{{ route('admin.registrations.activate', $r) }}" onsubmit="return confirm('Aktifkan kembali pendaftar ini?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="px-3 py-2 rounded-lg text-sm font-semibold bg-yellow-400 text-black hover:bg-yellow-300">
                                                        Aktifkan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                                        Data kosong.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-4 border-t border-white/10">
                    {{ $registrations->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
