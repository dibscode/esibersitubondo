<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-100 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('admin.registrations.index', ['status' => 'pending']) }}" class="bg-slate-900 overflow-hidden shadow-sm sm:rounded-lg border border-white/10 p-6">
                    <div class="text-sm text-gray-300">Pendaftar</div>
                    <div class="mt-2 text-3xl font-semibold text-yellow-400">{{ $pendingCount }}</div>
                    <div class="mt-1 text-xs text-gray-400">Menunggu konfirmasi kantor</div>
                </a>

                <a href="{{ route('admin.registrations.index', ['status' => 'verified']) }}" class="bg-slate-900 overflow-hidden shadow-sm sm:rounded-lg border border-white/10 p-6">
                    <div class="text-sm text-gray-300">Terverifikasi</div>
                    <div class="mt-2 text-3xl font-semibold text-green-300">{{ $verifiedCount }}</div>
                    <div class="mt-1 text-xs text-gray-400">Sudah di-ACC / selesai</div>
                </a>

                <a href="{{ route('admin.registrations.index', ['status' => 'rejected']) }}" class="bg-slate-900 overflow-hidden shadow-sm sm:rounded-lg border border-white/10 p-6">
                    <div class="text-sm text-gray-300">Tertolak</div>
                    <div class="mt-2 text-3xl font-semibold text-red-300">{{ $rejectedCount }}</div>
                    <div class="mt-1 text-xs text-gray-400">Ditolak oleh admin</div>
                </a>
            </div>

            <div class="mt-6 bg-slate-900 shadow-sm sm:rounded-lg border border-white/10 p-6">
                <div class="font-semibold text-gray-100">Catatan Operasional</div>
                <ul class="mt-2 text-sm text-gray-200 list-disc list-inside space-y-1">
                    <li>Pendaftar yang melewati masa berlaku (7 hari) akan masuk status Expired (tidak dihapus).</li>
                    <li>Admin bisa mengaktifkan kembali pendaftar dari menu Expired.</li>
                    <li>Unduh bukti pendaftaran per baris untuk arsip/konfirmasi.</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
