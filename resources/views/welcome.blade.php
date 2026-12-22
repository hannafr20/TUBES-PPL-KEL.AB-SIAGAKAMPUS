<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiagaKampus · Portal Kesiapsiagaan Banjir Telkom University</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-50 font-sans text-slate-800 antialiased">

    {{-- Top Navigation --}}
    <header class="border-b border-slate-200 bg-white/90 backdrop-blur sticky top-0 z-20">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-teal-600 text-white shadow-sm">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 15c2.5-2.5 5.5-2.5 8 0s5.5 2.5 8 0M3 9c2.5-2.5 5.5-2.5 8 0s5.5 2.5 8 0" />
                    </svg>
                </span>
                <div class="leading-tight">
                    <p class="text-[15px] font-extrabold tracking-tight text-slate-900">SiagaKampus</p>
                    <p class="text-[11px] font-medium text-slate-500">Telkom University</p>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-teal-700">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-teal-700">
                            Daftar
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    {{-- Hero --}}
    <main>
        <section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-900 to-teal-900 text-white">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-teal-500/15 px-3 py-1 text-xs font-semibold text-teal-300 ring-1 ring-inset ring-teal-400/30">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Portal Mitigasi & Tanggap Darurat Kampus
                    </span>
                    <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-5xl">
                        Siap hadapi banjir kampus dalam satu portal.
                    </h1>
                    <p class="mt-4 text-base leading-relaxed text-slate-300 sm:text-lg">
                        Laporkan genangan, kirim sinyal SOS darurat, pantau prakiraan cuaca, dan temukan zona parkir aman di lingkungan Telkom University secara cepat dan terkoordinasi.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="rounded-xl bg-teal-500 px-6 py-3 text-sm font-bold text-slate-950 shadow-sm transition hover:bg-teal-400">
                                Ke Dashboard Operasional
                            </a>
                            @if (Route::has('sos.create'))
                                <a href="{{ route('sos.create') }}"
                                   class="rounded-xl bg-rose-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-rose-700">
                                    Kirim SOS Darurat
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="rounded-xl bg-teal-500 px-6 py-3 text-sm font-bold text-slate-950 shadow-sm transition hover:bg-teal-400">
                                Masuk ke Portal
                            </a>
                            @if (Route::has('edukasi.index'))
                                <a href="{{ route('edukasi.index') }}"
                                   class="rounded-xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                                    Lihat Panduan Darurat
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </section>

        {{-- Fitur Utama --}}
        <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="max-w-xl">
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Layanan Utama</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Dirancang untuk civitas akademika</h2>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-teal-50 text-teal-700 font-bold">01</span>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Lapor Banjir</h3>
                    <p class="mt-1.5 text-sm text-slate-500">Kirim laporan genangan beserta foto dan lokasi agar tim cepat memverifikasi.</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-rose-50 text-rose-700 font-bold">02</span>
                    <h3 class="mt-4 text-base font-bold text-slate-900">SOS Darurat</h3>
                    <p class="mt-1.5 text-sm text-slate-500">Kirim sinyal bantuan dengan koordinat GPS dan pantau status penugasan tim.</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-sky-50 text-sky-700 font-bold">03</span>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Prakiraan Cuaca</h3>
                    <p class="mt-1.5 text-sm text-slate-500">Cek kondisi cuaca terkini dan prakiraan 7 hari beserta peluang hujan.</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-emerald-700 font-bold">04</span>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Parkir Aman & Edukasi</h3>
                    <p class="mt-1.5 text-sm text-slate-500">Ketahui zona parkir bebas genangan, nomor darurat, dan panduan P3K.</p>
                </article>
            </div>
        </section>

        {{-- Kontak Darurat --}}
        <section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-4 rounded-2xl border border-rose-200 bg-rose-50 p-6 sm:flex-row sm:items-center">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-rose-700">Butuh Bantuan Segera?</p>
                    <h2 class="mt-1 text-lg font-extrabold text-rose-950">Hubungi Layanan Darurat Nasional 112 atau Posko Tel-U</h2>
                    <p class="mt-0.5 text-sm text-rose-800">Posko Siaga & Klinik Telkom Medika: <span class="font-bold">022-7564108</span></p>
                </div>
                <a href="tel:112"
                   class="rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-rose-700">
                    Telepon 112
                </a>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-6 text-xs text-slate-500 sm:px-6 lg:px-8">
            <p>© {{ date('Y') }} SiagaKampus · Telkom University</p>
            <p>Sistem Informasi Kesiapsiagaan & Mitigasi Banjir Kampus</p>
        </div>
    </footer>
</body>
</html>
