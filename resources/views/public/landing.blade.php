<x-layouts.public>
    <div
        x-data="landingPage(
            {{ max(1, $images->count()) }},
            {{ $errors->any() ? 'true' : 'false' }},
            {{ session('already_registered') ? 'true' : 'false' }},
            {{ request()->boolean('daftar') ? 'true' : 'false' }},
            {{ (request()->boolean('cek') || request()->filled('nik')) ? 'true' : 'false' }},
            @js(data_get(session('registration_success'), 'code')),
            @js(data_get(session('registration_success'), 'download_url')),
            @js(request()->query('nik')),
        )"
        x-init="init()"
    >
        <section class="relative">
            <div class="relative h-[560px] sm:h-[600px] overflow-hidden">
                @php
                    $slides = $images->count() ? $images : collect([(object) ['image_path' => null]]);
                @endphp

                @foreach ($slides as $idx => $img)
                    <div
                        class="absolute inset-0 transition-opacity duration-700"
                        :class="activeSlide === {{ $idx }} ? 'opacity-100' : 'opacity-0'"
                    >
                        <div class="absolute inset-0">
                            @if ($img->image_path)
                                <img src="{{ asset('storage/'.$img->image_path) }}" alt="Slide" class="w-full h-full object-cover" />
                            @else
                                <img src="{{ asset('logo.png') }}" alt="Slide" class="w-full h-full object-cover opacity-20" />
                                <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950"></div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-b from-slate-950/75 via-black/45 to-slate-950/80"></div>
                        </div>

                        <div class="relative h-full">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-end pb-12 sm:pb-16">
                                <div class="w-full">
                                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                                        <div class="lg:col-span-12">
                                            <div class="inline-flex items-center px-3 py-1.5 rounded-md bg-yellow-400 text-black text-sm font-semibold">
                                                E-Siber Situbondo
                                            </div>

                                            <h1 class="mt-4 text-4xl sm:text-6xl font-semibold tracking-tight leading-tight">
                                                Layanan Penggantian Lampu Motor Bermasalah
                                            </h1>

                                            <p class="mt-4 text-gray-200 leading-relaxed max-w-2xl">
                                                Daftar cepat, dapat bukti pendaftaran berupa gambar, lalu konfirmasi ke admin.
                                            </p>

                                            <div class="mt-8 flex flex-wrap gap-3">
                                                <button
                                                    type="button"
                                                    @click="openRegister()"
                                                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-yellow-400 text-black font-semibold hover:bg-yellow-300"
                                                >
                                                    Daftar
                                                </button>

                                                <a
                                                    href="{{ route('landing', ['cek' => 1]) }}"
                                                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl border border-white/10 font-semibold hover:bg-white/5"
                                                >
                                                    Cek Status
                                                </a>
                                            </div>

                                            <div class="mt-4 text-xs text-gray-300">
                                                Setelah klik Simpan, akan muncul kode registrasi. Simpan kode tersebut dan unduh bukti pendaftaran.
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-5 flex gap-2 justify-center">
                                        @for ($i = 0; $i < $slides->count(); $i++)
                                            <button
                                                type="button"
                                                class="h-2.5 w-2.5 rounded-full transition"
                                                :class="activeSlide === {{ $i }} ? 'bg-yellow-400' : 'bg-white/30'"
                                                @click="activeSlide = {{ $i }}"
                                                aria-label="Slide {{ $i + 1 }}"
                                            ></button>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Tata Cara Menggunakan (Stepper) -->
        <section class="py-12 sm:py-16 bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <div class="text-yellow-400 font-semibold">Panduan</div>
                        <h2 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight">Tata Cara Menggunakan</h2>
                        <p class="mt-2 text-gray-300">Ikuti langkah berikut untuk pendaftaran dan konfirmasi.</p>
                    </div>
                </div>

                <div class="mt-8 bg-slate-900/40 border border-white/10 rounded-2xl p-6 sm:p-8">
                    <div class="relative">
                        <div class="absolute left-5 top-5 bottom-5 w-px bg-yellow-400/30"></div>

                        <ul class="space-y-6">
                            <li class="relative flex items-center gap-4">
                                <div class="relative z-10 h-10 w-10 rounded-full bg-yellow-400 text-black font-semibold flex items-center justify-center">1</div>
                                <div class="flex-1 min-h-16 rounded-xl border border-white/10 bg-slate-950/40 px-5 py-4 flex items-center">
                                    <div class="font-semibold text-gray-100">Klik tombol Daftar</div>
                                </div>
                            </li>
                            <li class="relative flex items-center gap-4">
                                <div class="relative z-10 h-10 w-10 rounded-full bg-yellow-400 text-black font-semibold flex items-center justify-center">2</div>
                                <div class="flex-1 min-h-16 rounded-xl border border-white/10 bg-slate-950/40 px-5 py-4 flex items-center">
                                    <div class="font-semibold text-gray-100">Isi formulir sesuai data pribadi</div>
                                </div>
                            </li>
                            <li class="relative flex items-center gap-4">
                                <div class="relative z-10 h-10 w-10 rounded-full bg-yellow-400 text-black font-semibold flex items-center justify-center">3</div>
                                <div class="flex-1 min-h-16 rounded-xl border border-white/10 bg-slate-950/40 px-5 py-4 flex items-center">
                                    <div class="font-semibold text-gray-100">Simpan bukti pendaftaran</div>
                                </div>
                            </li>
                            <li class="relative flex items-center gap-4">
                                <div class="relative z-10 h-10 w-10 rounded-full bg-yellow-400 text-black font-semibold flex items-center justify-center">4</div>
                                <div class="flex-1 min-h-16 rounded-xl border border-white/10 bg-slate-950/40 px-5 py-4 flex items-center">
                                    <div class="font-semibold text-gray-100">Kunjungi dan konfirmasi pendaftaran ke admin Polres Situbondo</div>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 rounded-xl border border-yellow-400/20 bg-yellow-400/5 p-4 text-sm text-gray-200">
                        Jika tidak hadir selama 7 hari, data otomatis kedaluwarsa dan harus daftar ulang.
                    </div>
                </div>
            </div>
        </section>

        <!-- Kontak Resmi + Peta -->
        <section class="py-12 sm:py-16 bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-slate-900/40 border border-white/10 rounded-2xl overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12">
                        <div class="lg:col-span-4 p-8">
                            <div class="text-2xl font-semibold tracking-tight text-yellow-400">Kontak Resmi Polres Situbondo</div>

                            <div class="mt-5 text-sm font-semibold text-gray-100">Kepolisian Republik Indonesia</div>

                            <div class="mt-3 space-y-1 text-sm text-gray-300">
                                <div>Alamat: Jl. Pb. Sudirman No. 30, Plaosan, Patokan, Kec. Situbondo, Kabupaten Situbondo, Jawa Timur, kode pos 68312</div>
                                <div>Telepon: (0338) 671505.</div>
                                <div>Website: <a href="https://tribratanews.situbondo.jatim.polri.go.id" target="_blank" rel="noopener" class="hover:text-white">tribratanews.situbondo.jatim.polri.go.id</a></div>
                            </div>

                            <div class="mt-6">
                                <a
                                    href="https://www.google.com/maps/search/?api=1&query=kantor%20polisi%20terdekat"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-yellow-400 text-black font-semibold hover:bg-yellow-300"
                                >
                                    Kantor Polisi Terdekat
                                </a>
                            </div>
                        </div>

                        <div class="lg:col-span-8">
                            <div class="h-[320px] sm:h-[380px] lg:h-full bg-slate-950">
                                <iframe
                                    title="Peta"
                                    class="w-full h-full"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    src="https://www.google.com/maps?q=Polres%20Situbondo&output=embed"
                                ></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Register Modal -->
        <div x-cloak x-show="registerOpen" class="fixed inset-0 z-50" aria-modal="true" role="dialog">
            <div class="absolute inset-0 bg-black/50" @click="registerOpen = false"></div>
            <div class="absolute inset-0 flex items-start sm:items-center justify-center p-4 overflow-y-auto">
                <div class="w-full max-w-3xl bg-slate-900 rounded-2xl shadow-xl overflow-hidden border border-white/10 flex flex-col max-h-[calc(100vh-2rem)]">
                    <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between bg-slate-900 text-gray-100">
                        <div>
                            <div class="font-semibold text-gray-100">Form Pendaftaran</div>
                            <div class="text-xs text-gray-300">Lengkapi data, lalu Simpan untuk unduh bukti. <span class="text-red-400">*</span> wajib diisi.</div>
                        </div>
                        <button type="button" class="h-9 w-9 inline-flex items-center justify-center rounded-lg text-gray-300 hover:text-white hover:bg-white/5" @click="registerOpen = false">✕</button>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('registration.store') }}"
                        enctype="multipart/form-data"
                        class="bg-slate-900 text-gray-100 flex flex-col flex-1 min-h-0"
                        x-ref="registerForm"
                        @submit.prevent="submitRegistration"
                    >
                        @csrf

                        <div class="p-6 overflow-y-auto min-h-0">

                        <template x-if="ajaxErrors.length">
                            <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-200">
                                <div class="font-semibold">Periksa kembali input Anda.</div>
                                <ul class="mt-2 list-disc list-inside">
                                    <template x-for="(msg, idx) in ajaxErrors" :key="idx">
                                        <li x-text="msg"></li>
                                    </template>
                                </ul>
                            </div>
                        </template>

                        @if ($errors->any())
                            <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-200">
                                <div class="font-semibold">Periksa kembali input Anda.</div>
                                <ul class="mt-2 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm font-medium text-gray-200">NIK <span class="text-red-400">*</span></label>
                                <input name="nik" value="{{ old('nik') }}" inputmode="numeric" class="mt-1 w-full rounded-lg bg-slate-950/80 px-4 py-2.5 text-white border border-white/15 focus:border-yellow-400 focus:ring-yellow-400 placeholder:text-gray-400" placeholder="Contoh: 3512010100000001 (16 digit)" required />
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-200">Nama <span class="text-red-400">*</span></label>
                                <input name="nama" value="{{ old('nama') }}" class="mt-1 w-full rounded-lg bg-slate-950/80 px-4 py-2.5 text-white border border-white/15 focus:border-yellow-400 focus:ring-yellow-400 placeholder:text-gray-400" placeholder="Contoh: Budi Santoso" required />
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-gray-200">Alamat <span class="text-red-400">*</span></label>
                                <textarea name="alamat" rows="3" class="mt-1 w-full rounded-lg bg-slate-950/80 px-4 py-2.5 text-white border border-white/15 focus:border-yellow-400 focus:ring-yellow-400 placeholder:text-gray-400" placeholder="Contoh: Jl. PB Sudirman No. 30, Situbondo" required>{{ old('alamat') }}</textarea>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-200">Jenis Kelamin <span class="text-red-400">*</span></label>
                                <select name="jenis_kelamin" class="mt-1 w-full rounded-lg bg-slate-950/80 px-4 py-2.5 text-white border border-white/15 focus:border-yellow-400 focus:ring-yellow-400" required>
                                    <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }}>Pilih</option>
                                    <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-200">Nomor Plat <span class="text-red-400">*</span></label>
                                <input name="nomor_plat" value="{{ old('nomor_plat') }}" class="mt-1 w-full rounded-lg bg-slate-950/80 px-4 py-2.5 text-white border border-white/15 focus:border-yellow-400 focus:ring-yellow-400 placeholder:text-gray-400" placeholder="Contoh: P 1234 AB" required />
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-200">Merk Kendaraan <span class="text-red-400">*</span></label>
                                <input name="merk_kendaraan" value="{{ old('merk_kendaraan') }}" class="mt-1 w-full rounded-lg bg-slate-950/80 px-4 py-2.5 text-white border border-white/15 focus:border-yellow-400 focus:ring-yellow-400 placeholder:text-gray-400" placeholder="Contoh: Honda" required />
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-200">Tahun Kendaraan <span class="text-red-400">*</span></label>
                                <input type="number" name="tahun_kendaraan" value="{{ old('tahun_kendaraan') }}" class="mt-1 w-full rounded-lg bg-slate-950/80 px-4 py-2.5 text-white border border-white/15 focus:border-yellow-400 focus:ring-yellow-400 placeholder:text-gray-400" placeholder="Contoh: 2020" min="1970" max="{{ now()->format('Y') }}" required />
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-gray-200">Foto Motor <span class="text-red-400">*</span></label>
                                <input type="file" name="foto_motor" accept="image/*" class="mt-1 w-full rounded-lg bg-slate-950/80 px-3 py-2 text-white border border-white/15 focus:border-yellow-400 focus:ring-yellow-400 file:me-3 file:rounded-md file:border-0 file:bg-yellow-400 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-black hover:file:bg-yellow-300" required />
                                <div class="mt-1 text-xs text-gray-400">Format: JPG/PNG, maks 4MB.</div>
                            </div>
                        </div>

                        </div>

                        <div class="px-6 pb-6 pt-4 border-t border-white/10 flex items-center justify-end gap-3 bg-slate-900">
                            <button type="button" class="px-4 py-2 rounded-lg border border-white/10 hover:bg-white/5" @click="registerOpen = false">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-yellow-400 text-black font-semibold hover:bg-yellow-300" :disabled="submitting" :class="submitting ? 'opacity-70 cursor-not-allowed' : ''">
                                <span x-show="!submitting">Simpan</span>
                                <span x-show="submitting">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Status Modal -->
        <div x-cloak x-show="statusOpen" class="fixed inset-0 z-50" aria-modal="true" role="dialog">
            <div class="absolute inset-0 bg-black/50" @click="statusOpen = false"></div>
            <div class="absolute inset-0 flex items-center justify-center p-4">
                <div class="w-full max-w-2xl bg-slate-900 rounded-2xl shadow-xl overflow-hidden border border-white/10">
                    <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between bg-slate-900 text-gray-100">
                        <div>
                            <div class="font-semibold text-gray-100">Cek Status Pendaftaran</div>
                            <div class="text-xs text-gray-300">Masukkan NIK untuk melihat status pendaftaran.</div>
                        </div>
                        <button type="button" class="h-9 w-9 inline-flex items-center justify-center rounded-lg text-gray-300 hover:text-white hover:bg-white/5" @click="statusOpen = false">✕</button>
                    </div>

                    <div class="p-6">
                        <form class="flex flex-col sm:flex-row gap-3" @submit.prevent="checkStatus">
                            <input
                                x-model="statusNik"
                                inputmode="numeric"
                                placeholder="NIK (16 digit)"
                                class="w-full rounded-lg bg-slate-950/80 px-4 py-2.5 text-white border border-white/15 focus:border-yellow-400 focus:ring-yellow-400 placeholder:text-gray-400"
                                required
                            />
                            <button type="submit" class="shrink-0 px-5 py-2.5 rounded-lg bg-yellow-400 text-black font-semibold hover:bg-yellow-300" :disabled="statusSubmitting" :class="statusSubmitting ? 'opacity-70 cursor-not-allowed' : ''">
                                <span x-show="!statusSubmitting">Cek</span>
                                <span x-show="statusSubmitting">Memeriksa...</span>
                            </button>
                        </form>

                        <template x-if="statusError">
                            <div class="mt-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-200" x-text="statusError"></div>
                        </template>

                        <template x-if="statusResult">
                            <div class="mt-6 rounded-xl border border-white/10 bg-slate-950/40 p-5">
                                <template x-if="!statusResult.found">
                                    <div>
                                        <div class="font-semibold text-gray-100">Status: Tidak ditemukan</div>
                                        <div class="mt-1 text-sm text-gray-200" x-text="statusResult.message"></div>
                                    </div>
                                </template>

                                <template x-if="statusResult.found">
                                    <div>
                                        <div class="font-semibold text-gray-100">Kode Registrasi: <span x-text="statusResult.registration_code"></span></div>

                                        <div class="mt-2 text-sm text-gray-200">
                                            Status:
                                            <span class="font-semibold" x-text="statusLabel(statusResult.status)"></span>
                                        </div>

                                        <div class="mt-3 text-xs text-gray-300">
                                            Berlaku sampai: <span x-text="statusResult.expires_at || '-' "></span>
                                        </div>

                                        <template x-if="statusResult.status === 'rejected' && statusResult.rejection_reason">
                                            <div class="mt-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-200">
                                                <div class="font-semibold">Alasan Ditolak</div>
                                                <div class="mt-1" x-text="statusResult.rejection_reason"></div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <div class="mt-6 text-xs text-gray-300">
                            Catatan: Bila Anda sudah mendaftar, bawa bukti pendaftaran (gambar) saat konfirmasi ke admin.
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-end gap-3">
                            <button type="button" class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-white/10 text-sm font-semibold text-gray-200 hover:bg-white/5" @click="statusOpen = false">
                                Close
                            </button>
                            <button type="button" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-yellow-400 text-sm font-semibold text-black hover:bg-yellow-300" @click="statusOpen = false; openRegister()">
                                Daftar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Modal -->
        <div x-cloak x-show="successOpen" class="fixed inset-0 z-50" aria-modal="true" role="dialog">
            <div class="absolute inset-0 bg-black/50" @click="successOpen = false"></div>
            <div class="absolute inset-0 flex items-center justify-center p-4">
                <div class="w-full max-w-lg bg-slate-900 rounded-2xl shadow-xl overflow-hidden border border-white/10">
                    <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
                        <div>
                            <div class="font-semibold text-gray-100">Pendaftaran Berhasil</div>
                            <div class="text-xs text-gray-300">Simpan kode registrasi Anda.</div>
                        </div>
                        <button type="button" class="h-9 w-9 inline-flex items-center justify-center rounded-lg text-gray-300 hover:text-white hover:bg-white/5" @click="successOpen = false">✕</button>
                    </div>

                    <div class="p-6 text-sm text-gray-200">
                        <div class="text-gray-300">Kode Registrasi</div>
                        <div class="mt-2 flex items-center gap-2">
                            <input
                                type="text"
                                readonly
                                class="w-full rounded-lg bg-slate-950/80 text-white border border-white/15 focus:border-yellow-400 focus:ring-yellow-400"
                                :value="successCode || ''"
                            />
                            <button
                                type="button"
                                class="shrink-0 px-4 py-2 rounded-lg border border-white/10 hover:bg-white/5"
                                @click="copyCode()"
                                :disabled="!successCode"
                            >
                                Salin
                            </button>
                        </div>

                        <div class="mt-4 text-xs text-gray-300">
                            Simpan kode ini untuk keperluan konfirmasi di kantor.
                        </div>
                    </div>

                    <div class="px-6 pb-6 flex justify-end gap-3">
                        <a
                            x-show="downloadUrl"
                            :href="downloadUrl"
                            class="px-4 py-2 rounded-lg bg-yellow-400 text-black font-semibold hover:bg-yellow-300"
                        >
                            Unduh Bukti
                        </a>
                        <button type="button" class="px-4 py-2 rounded-lg border border-white/10 hover:bg-white/5" @click="successOpen = false">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Already Registered Modal -->
        <div x-cloak x-show="alreadyRegisteredOpen" class="fixed inset-0 z-50" aria-modal="true" role="dialog">
            <div class="absolute inset-0 bg-black/50" @click="alreadyRegisteredOpen = false"></div>
            <div class="absolute inset-0 flex items-center justify-center p-4">
                <div class="w-full max-w-lg bg-slate-900 rounded-2xl shadow-xl overflow-hidden border border-white/10">
                    <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
                        <div class="font-semibold text-gray-100">Pemberitahuan</div>
                        <button type="button" class="text-gray-300 hover:text-white" @click="alreadyRegisteredOpen = false">✕</button>
                    </div>
                    <div class="p-6 text-sm text-gray-200">
                        Anda sudah mendaftar dan data Anda masih aktif (belum kedaluwarsa). Silakan kunjungi kantor untuk verifikasi data.
                    </div>
                    <div class="px-6 pb-6 flex justify-end gap-3">
                        <button type="button" class="px-4 py-2 rounded-lg border border-white/10 hover:bg-white/5" @click="alreadyRegisteredOpen = false; openStatus()">Cek Status</button>
                        <button type="button" class="px-4 py-2 rounded-lg bg-yellow-400 text-black font-semibold hover:bg-yellow-300" @click="alreadyRegisteredOpen = false">Mengerti</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function landingPage(
            slideCount,
            hasErrors,
            alreadyRegistered,
            forceOpenRegister = false,
            forceOpenStatus = false,
            initialSuccessCode = null,
            initialDownloadUrl = null,
            initialNik = null,
        ) {
            return {
                activeSlide: 0,
                intervalId: null,
                registerOpen: false,
                alreadyRegisteredOpen: false,
                statusOpen: false,
                successOpen: false,
                successCode: initialSuccessCode,
                downloadUrl: initialDownloadUrl,
                autoDownloadedUrl: null,
                statusNik: initialNik || '',
                statusSubmitting: false,
                statusError: '',
                statusResult: null,
                ajaxErrors: [],
                submitting: false,
                init() {
                    if (slideCount > 1) {
                        this.intervalId = setInterval(() => {
                            this.activeSlide = (this.activeSlide + 1) % slideCount;
                        }, 5000);
                    }

                    if (hasErrors) {
                        this.registerOpen = true;
                    }

                    if (forceOpenRegister) {
                        this.registerOpen = true;
                    }

                    if (forceOpenStatus) {
                        this.statusOpen = true;
                        if (this.statusNik) {
                            this.checkStatus();
                        }
                    }

                    if (alreadyRegistered) {
                        this.alreadyRegisteredOpen = true;
                    }

                    if (this.successCode) {
                        this.successOpen = true;
                    }
                },
                openRegister() {
                    this.registerOpen = true;
                },
                openStatus() {
                    this.statusOpen = true;
                },
                statusLabel(status) {
                    if (status === 'pending') return 'Terdaftar';
                    if (status === 'verified') return 'Terverifikasi';
                    if (status === 'rejected') return 'Tertolak';
                    if (status === 'expired') return 'Expired';
                    return status || '-';
                },
                async checkStatus() {
                    this.statusError = '';
                    this.statusResult = null;
                    this.statusSubmitting = true;

                    try {
                        const params = new URLSearchParams({ nik: (this.statusNik || '').trim() });
                        const res = await fetch(`{{ route('status.index') }}?${params.toString()}`, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            },
                        });

                        if (res.status === 422) {
                            const data = await res.json();
                            const errors = data?.errors || {};
                            const msgs = Object.values(errors).flat();
                            this.statusError = msgs[0] || 'Input tidak valid.';
                            return;
                        }

                        if (!res.ok) {
                            this.statusError = 'Terjadi kesalahan. Silakan coba lagi.';
                            return;
                        }

                        this.statusResult = await res.json();
                    } catch (e) {
                        this.statusError = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
                    } finally {
                        this.statusSubmitting = false;
                    }
                },
                async submitRegistration() {
                    this.ajaxErrors = [];
                    this.submitting = true;

                    try {
                        const form = this.$refs.registerForm;
                        const formData = new FormData(form);

                        const res = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            },
                        });

                        if (res.status === 409) {
                            this.registerOpen = false;
                            this.alreadyRegisteredOpen = true;
                            return;
                        }

                        if (res.status === 422) {
                            const data = await res.json();
                            const errors = data?.errors || {};
                            this.ajaxErrors = Object.values(errors).flat();
                            return;
                        }

                        if (!res.ok) {
                            this.ajaxErrors = ['Terjadi kesalahan. Silakan coba lagi.'];
                            return;
                        }

                        const data = await res.json();
                        this.successCode = data.registration_code;
                        this.downloadUrl = data.download_url;

                        this.registerOpen = false;
                        this.successOpen = true;

                        // Auto-download bukti pendaftaran.
                        setTimeout(() => this.tryAutoDownload(this.downloadUrl), 50);

                        try {
                            form.reset();
                        } catch (e) {}
                    } catch (e) {
                        this.ajaxErrors = ['Terjadi kesalahan jaringan. Silakan coba lagi.'];
                    } finally {
                        this.submitting = false;
                    }
                },
                tryAutoDownload(url) {
                    if (!url) return;
                    if (this.autoDownloadedUrl === url) return;

                    this.autoDownloadedUrl = url;

                    // Preferred: hidden iframe (commonly works for file downloads without popup blockers).
                    try {
                        const iframe = document.createElement('iframe');
                        iframe.style.display = 'none';
                        iframe.src = url;
                        document.body.appendChild(iframe);

                        // Cleanup after a short delay.
                        setTimeout(() => {
                            try {
                                document.body.removeChild(iframe);
                            } catch (e) {}
                        }, 2000);

                        return;
                    } catch (e) {
                        // fallback below
                    }

                    // Fallback: anchor click.
                    try {
                        const a = document.createElement('a');
                        a.href = url;
                        a.rel = 'noopener';
                        a.style.display = 'none';
                        a.setAttribute('download', '');
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                    } catch (e) {
                        // If blocked by the browser, user can still click the "Unduh Bukti" button.
                    }
                },
                async copyCode() {
                    if (!this.successCode) return;

                    try {
                        await navigator.clipboard.writeText(this.successCode);
                    } catch (e) {
                        const input = document.createElement('input');
                        input.value = this.successCode;
                        document.body.appendChild(input);
                        input.select();
                        document.execCommand('copy');
                        document.body.removeChild(input);
                    }
                },
            }
        }
    </script>
</x-layouts.public>
