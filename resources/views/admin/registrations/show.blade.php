<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-100 leading-tight">
                Detail Pendaftar
            </h2>

            <div class="flex items-center gap-2">
                <a href="{{ url()->previous() }}" class="px-3 py-2 rounded-lg text-sm border border-white/10 text-gray-200 hover:bg-white/5">
                    Kembali
                </a>
                <a href="{{ route('admin.registrations.download', $registration) }}" class="px-3 py-2 rounded-lg text-sm font-semibold bg-yellow-400 text-black hover:bg-yellow-300">
                    Download Bukti
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ photoOpen: false, zoomed: false }" @keydown.escape.window="photoOpen = false; zoomed = false">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-slate-900 border border-white/10 rounded-2xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-white/10">
                        <div class="text-sm text-gray-300">Kode Registrasi</div>
                        <div class="text-xl font-semibold text-gray-100">{{ $registration->registration_code }}</div>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <div class="text-gray-400">NIK</div>
                            <div class="text-gray-100 font-medium">{{ $registration->nik }}</div>
                        </div>
                        <div>
                            <div class="text-gray-400">Nama</div>
                            <div class="text-gray-100 font-medium">{{ $registration->nama }}</div>
                        </div>
                        <div class="md:col-span-2">
                            <div class="text-gray-400">Alamat</div>
                            <div class="text-gray-100 font-medium whitespace-pre-line">{{ $registration->alamat }}</div>
                        </div>
                        <div>
                            <div class="text-gray-400">Jenis Kelamin</div>
                            <div class="text-gray-100 font-medium">{{ $registration->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                        </div>
                        <div>
                            <div class="text-gray-400">Status</div>
                            <div class="text-gray-100 font-medium">{{ ucfirst($registration->status) }}</div>
                        </div>

                        <div>
                            <div class="text-gray-400">Nomor Plat</div>
                            <div class="text-gray-100 font-medium">{{ $registration->nomor_plat }}</div>
                        </div>
                        <div>
                            <div class="text-gray-400">Kendaraan</div>
                            <div class="text-gray-100 font-medium">{{ $registration->merk_kendaraan }} ({{ $registration->tahun_kendaraan }})</div>
                        </div>

                        <div>
                            <div class="text-gray-400">Tanggal Daftar</div>
                            <div class="text-gray-100 font-medium">{{ $registration->created_at->format('d-m-Y H:i') }}</div>
                        </div>
                        <div>
                            <div class="text-gray-400">Berlaku Sampai</div>
                            <div class="text-gray-100 font-medium">{{ optional($registration->expires_at)->format('d-m-Y H:i') ?? '-' }}</div>
                        </div>

                        <div>
                            <div class="text-gray-400">Verifikasi</div>
                            <div class="text-gray-100 font-medium">{{ optional($registration->verified_at)->format('d-m-Y H:i') ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-gray-400">Ditolak</div>
                            <div class="text-gray-100 font-medium">{{ optional($registration->rejected_at)->format('d-m-Y H:i') ?? '-' }}</div>
                        </div>

                        @if ($registration->rejection_reason)
                            <div class="md:col-span-2">
                                <div class="text-gray-400">Alasan Ditolak</div>
                                <div class="mt-1 text-gray-100 font-medium whitespace-pre-line">{{ $registration->rejection_reason }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-slate-900 border border-white/10 rounded-2xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-white/10">
                        <div class="font-semibold text-gray-100">Foto Motor</div>
                        <div class="text-xs text-gray-300">Klik gambar untuk melihat & zoom.</div>
                    </div>

                    <div class="p-6">
                        <button type="button" class="block w-full" @click="photoOpen = true; zoomed = false">
                            <img
                                src="{{ asset('storage/'.$registration->motor_photo_path) }}"
                                alt="Foto motor"
                                class="w-full rounded-xl border border-white/10 object-cover"
                            />
                        </button>

                        @if ($registration->proof_image_path)
                            <div class="mt-5">
                                <div class="text-sm font-semibold text-gray-100">Bukti Pendaftaran</div>
                                <a
                                    href="{{ route('admin.registrations.download', $registration) }}"
                                    class="mt-2 inline-flex items-center justify-center w-full px-4 py-2 rounded-lg bg-yellow-400 text-black font-semibold hover:bg-yellow-300"
                                >
                                    Download Bukti
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div x-cloak x-show="photoOpen" class="fixed inset-0 z-50" aria-modal="true" role="dialog">
        <div class="absolute inset-0 bg-black/70" @click="photoOpen = false; zoomed = false"></div>
        <div class="absolute inset-0 p-4 flex items-center justify-center">
            <div class="w-full max-w-5xl bg-slate-900 rounded-2xl shadow-xl overflow-hidden border border-white/10">
                <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-gray-100">Foto Motor</div>
                        <div class="text-xs text-gray-300">Klik foto untuk zoom in/out.</div>
                    </div>
                    <button type="button" class="h-9 w-9 inline-flex items-center justify-center rounded-lg text-gray-300 hover:text-white hover:bg-white/5" @click="photoOpen = false; zoomed = false">✕</button>
                </div>

                <div class="p-4">
                    <div class="max-h-[70vh] overflow-auto rounded-xl border border-white/10 bg-slate-950/30">
                        <img
                            src="{{ asset('storage/'.$registration->motor_photo_path) }}"
                            alt="Foto motor"
                            class="w-full h-auto transition-transform duration-200 select-none"
                            :class="zoomed ? 'scale-150 cursor-zoom-out' : 'scale-100 cursor-zoom-in'"
                            @click="zoomed = !zoomed"
                        />
                    </div>
                </div>

                <div class="px-6 pb-6 flex justify-end">
                    <button type="button" class="px-4 py-2 rounded-lg border border-white/10 hover:bg-white/5" @click="photoOpen = false; zoomed = false">Close</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
