<x-layouts.public>
    <section class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-slate-900 rounded-2xl border border-white/10 shadow-sm p-6 sm:p-8">
                <h1 class="text-2xl font-semibold tracking-tight">Cek Status Pendaftaran</h1>
                <p class="mt-1 text-sm text-gray-300">Masukkan NIK untuk melihat status pendaftaran.</p>

                <form class="mt-6 flex flex-col sm:flex-row gap-3" method="GET" action="{{ route('status.index') }}">
                    <input
                        name="nik"
                        value="{{ $nik }}"
                        placeholder="NIK (16 digit)"
                        class="w-full rounded-lg bg-slate-950/80 px-4 py-2.5 text-white border border-white/15 focus:border-yellow-400 focus:ring-yellow-400 placeholder:text-gray-400"
                        required
                    />
                    <button type="submit" class="shrink-0 px-5 py-2.5 rounded-lg bg-yellow-400 text-black font-semibold hover:bg-yellow-300">
                        Cek
                    </button>
                </form>

                @if ($nik)
                    <div class="mt-6 rounded-xl border border-white/10 bg-slate-950/40 p-5">
                        @if (! $registration)
                            <div class="font-semibold text-gray-100">Status: Tidak ditemukan</div>
                            <div class="mt-1 text-sm text-gray-200">NIK belum terdaftar atau data sudah kedaluwarsa (expired).</div>
                        @else
                            <div class="font-semibold text-gray-100">Kode Registrasi: {{ $registration->registration_code }}</div>

                            @if ($registration->isPending())
                                <div class="mt-2 text-sm text-gray-200">
                                    Status: <span class="font-semibold">Terdaftar</span> — Silakan kunjungi kantor untuk verifikasi.
                                </div>
                            @elseif ($registration->isVerified())
                                <div class="mt-2 text-sm text-gray-200">
                                    Status: <span class="font-semibold">Terverifikasi</span>.
                                </div>
                            @elseif ($registration->isRejected())
                                <div class="mt-2 text-sm text-gray-200">
                                    Status: <span class="font-semibold">Tertolak</span>.
                                </div>
                            @endif

                            <div class="mt-3 text-xs text-gray-300">
                                Berlaku sampai: {{ optional($registration->expires_at)->format('d-m-Y H:i') ?? '-' }}
                            </div>
                        @endif
                    </div>
                @endif

                <div class="mt-6 text-xs text-gray-300">
                    Catatan: Bila Anda sudah mendaftar, bawa bukti pendaftaran (gambar) saat konfirmasi ke admin.
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <a href="{{ route('landing') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-white/10 text-sm font-semibold text-gray-200 hover:bg-white/5">
                        Kembali ke Home
                    </a>
                    <a href="{{ route('landing', ['daftar' => 1]) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-yellow-400 text-sm font-semibold text-black hover:bg-yellow-300">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
