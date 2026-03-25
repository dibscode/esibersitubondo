<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'E-Siber Situbondo') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:400,500,600,700&display=swap" rel="stylesheet" />

    <script>
        tailwind = window.tailwind || {};
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: [
                            'Montserrat',
                            'ui-sans-serif',
                            'system-ui',
                            '-apple-system',
                            'Segoe UI',
                            'Roboto',
                            'Arial',
                            'Noto Sans',
                            'Liberation Sans',
                            'sans-serif',
                        ],
                    },
                },
            },
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root { --color-brand: {{ \App\Support\BrandColor::hex() }}; }

        [x-cloak] { display: none !important; }

        body {
            font-family: "Montserrat", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, "Noto Sans", "Liberation Sans", sans-serif;
        }

        /* Keep autofilled fields dark in Chrome */
        input:-webkit-autofill,
        textarea:-webkit-autofill,
        select:-webkit-autofill {
            -webkit-text-fill-color: #fff;
            transition: background-color 9999s ease-out 0s;
            box-shadow: 0 0 0px 1000px rgba(2, 6, 23, 0.8) inset;
            -webkit-box-shadow: 0 0 0px 1000px rgba(2, 6, 23, 0.8) inset;
            caret-color: #fff;
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-950 text-gray-100">
    <header class="sticky top-0 z-40 bg-slate-950/85 backdrop-blur border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-2">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="h-9 rounded" />
                <div class="leading-tight">
                    <div class="font-semibold">E-Siber Situbondo</div>
                        <div class="text-xs text-gray-300">Situbondo Benderang</div>
                </div>
            </a>

            <nav class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-lg border border-white/10 text-sm font-semibold hover:bg-white/5">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 rounded-lg border border-white/10 text-sm font-semibold hover:bg-white/5">
                            Login
                        </a>
                    @endauth

                <a href="{{ route('landing', ['cek' => 1]) }}" class="bg-yellow-400 text-black inline-flex items-center px-4 py-2 rounded-lg border border-white/10 text-sm font-semibold hover:bg-yellow-300">
                    Cek Status
                </a>
            </nav>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="border-t border-white/10 bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                <div class="md:col-span-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('logo.png') }}" alt="Logo" class="h-12 rounded" />
                        <div>
                            <div class="font-semibold text-gray-100">Kepolisian Republik Indonesia</div>
                            <div class="text-xs text-gray-300">E-Siber Situbondo</div>
                        </div>
                    </div>

                    <div class="mt-4 text-sm text-gray-300">
                        Gunakan bukti pendaftaran untuk konfirmasi di kantor.
                    </div>
                </div>

                <div class="md:col-span-8">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-8 text-sm">
                        <div>
                            <div class="font-semibold text-gray-100">Tentang</div>
                            <div class="mt-4 space-y-2 text-gray-300">
                                <a href="{{ route('landing') }}" class="block hover:text-white">Beranda</a>
                                <a href="{{ route('landing', ['cek' => 1]) }}" class="block hover:text-white">Cek Status</a>
                                <a href="{{ route('landing', ['daftar' => 1]) }}" class="block hover:text-white">Pendaftaran</a>
                            </div>
                        </div>

                        <div>
                            <div class="font-semibold text-gray-100">Layanan</div>
                            <div class="mt-4 space-y-2 text-gray-300">
                                <a href="{{ route('landing', ['daftar' => 1]) }}" class="block hover:text-white">Daftar Penggantian Lampu</a>
                                <a href="{{ route('landing', ['cek' => 1]) }}" class="block hover:text-white">Cek Status Pendaftaran</a>
                            </div>
                        </div>

                        <div>
                            <div class="font-semibold text-gray-100">Fitur</div>
                            <div class="mt-4 space-y-2 text-gray-300">
                                <a href="{{ route('landing', ['daftar' => 1]) }}" class="block hover:text-white">Form Pendaftaran</a>
                                <a href="{{ route('landing', ['cek' => 1]) }}" class="block hover:text-white">Status (Modal)</a>
                            </div>
                        </div>

                        <div>
                            <div class="font-semibold text-gray-100">Akun</div>
                            <div class="mt-4 space-y-2 text-gray-300">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="block hover:text-white">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="block hover:text-white">Login</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-white/10 text-xs text-gray-400">
                <div>&copy; {{ now()->format('Y') }} E-Siber Situbondo</div>
            </div>
        </div>
    </footer>
</body>
</html>
