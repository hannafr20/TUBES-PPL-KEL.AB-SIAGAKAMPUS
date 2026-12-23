<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edukasi Bencana & Pertolongan Pertama (PBI 13) - SiagaKampus</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen">

    ```blade
    <!-- Navbar PBI 13 -->
    <nav class="bg-slate-900/90 backdrop-blur border-b border-slate-800 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase bg-emerald-600 text-white rounded-full">PBI 13</span>
                <div>
                    <h1 class="font-extrabold text-sm sm:text-base text-white leading-tight">
                        SiagaKampus · Pusat Edukasi Bencana
                    </h1>
                    <p class="text-[11px] text-slate-400">
                        Akses: User (Mahasiswa/i), Admin, & Dosen
                        @auth
                            · Login sebagai
                            <span class="text-emerald-400 font-semibold">
                                {{ auth()->user()->name }} ({{ auth()->user()->role ?? 'user' }})
                            </span>
                        @endauth
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                <a href="{{ route('reports.create') }}"
                   class="px-3 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white transition">
                    🚨 Lapor Banjir (PBI 4)
                </a>

                <a href="{{ route('inventories.index') }}"
                   class="px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white transition">
                    🎒 Inventaris (PBI 12)
                </a>
            </div>
        </div>
    </nav>
```
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                <a href="{{ route('reports.create') }}" class="px-3 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white transition">
                    🚨 Lapor Banjir (PBI 4)
                </a>
                <a href="{{ route('inventories.index') }}" class="px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white transition">
                    🎒 Inventaris (PBI 12)
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            {{-- Filter & Pencarian --}}
            <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:flex-row md:items-center md:justify-between">
                <div class="flex flex-wrap gap-2 text-xs font-bold">
                    <button type="button" onclick="filterTab('all')" data-tab="all" class="tab-btn rounded-xl bg-teal-600 px-3.5 py-2 text-white">Semua Materi</button>
                    <button type="button" onclick="filterTab('darurat')" data-tab="darurat" class="tab-btn rounded-xl bg-slate-100 px-3.5 py-2 text-slate-600 hover:bg-slate-200">Nomor Darurat</button>
                    <button type="button" onclick="filterTab('atribut')" data-tab="atribut" class="tab-btn rounded-xl bg-slate-100 px-3.5 py-2 text-slate-600 hover:bg-slate-200">Penggunaan Atribut</button>
                    <button type="button" onclick="filterTab('p3k')" data-tab="p3k" class="tab-btn rounded-xl bg-slate-100 px-3.5 py-2 text-slate-600 hover:bg-slate-200">Pertolongan Pertama</button>
                </div>
                <input type="text" id="searchEdukasi" placeholder="Cari nomor darurat, perahu karet, P3K..."
                       class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500 md:w-72">
            </div>

            {{-- Nomor Darurat --}}
            <section id="sec-darurat" class="edu-section space-y-4">
                <h3 class="text-lg font-bold text-slate-800">Nomor-Nomor Darurat Bencana</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($emergencyNumbers as $em)
                        <article class="edu-card flex flex-col justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-rose-300">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wide text-rose-600">{{ $em['kategori'] }}</span>
                                <h4 class="mt-0.5 text-sm font-bold text-slate-800">{{ $em['nama'] }}</h4>
                                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">{{ $em['deskripsi'] }}</p>
                            </div>
                            <a href="tel:{{ preg_replace('/[^0-9]/', '', $em['nomor']) }}"
                               class="inline-flex w-full items-center justify-center rounded-xl bg-rose-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-rose-700">
                                {{ $em['nomor'] }}
                            </a>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- Penggunaan Atribut --}}
            <section id="sec-atribut" class="edu-section space-y-4">
                <h3 class="text-lg font-bold text-slate-800">Penggunaan & Pemanfaatan Atribut</h3>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($attributeGuides as $attr)
                        <article class="edu-card space-y-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-center gap-2.5">
                                <span class="text-2xl" aria-hidden="true">{{ $attr['ikon'] }}</span>
                                <h4 class="text-base font-bold text-slate-800">{{ $attr['nama'] }}</h4>
                            </div>
                            <p class="rounded-xl bg-sky-50 px-3 py-2 text-xs text-sky-900">
                                <strong>Fungsi:</strong> {{ $attr['fungsi'] }}
                            </p>
                            <div>
                                <p class="mb-1.5 text-xs font-bold text-slate-700">Cara Penggunaan:</p>
                                <ol class="list-decimal list-inside space-y-1 text-xs leading-relaxed text-slate-600">
                                    @foreach ($attr['langkah'] as $step)
                                        <li>{{ $step }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- Pertolongan Pertama --}}
            <section id="sec-p3k" class="edu-section space-y-4">
                <h3 class="text-lg font-bold text-slate-800">Panduan Pertolongan Pertama</h3>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($firstAidGuides as $fa)
                        <article class="edu-card space-y-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-base font-bold text-slate-800">{{ $fa['kondisi'] }}</h4>
                                <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-[11px] font-bold text-teal-700 ring-1 ring-inset ring-teal-200">
                                    {{ $fa['tingkat'] }}
                                </span>
                            </div>
                            <p class="rounded-xl bg-amber-50 px-3 py-2 text-xs text-amber-900">
                                <strong>Tanda / Gejala:</strong> {{ $fa['gejala'] }}
                            </p>
                            <div>
                                <p class="mb-1.5 text-xs font-bold text-slate-700">Langkah Pertolongan Pertama:</p>
                                <ol class="list-decimal list-inside space-y-1 text-xs leading-relaxed text-slate-600">
                                    @foreach ($fa['langkah'] as $step)
                                        <li>{{ $step }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </div>

    <script>
        function filterTab(tab) {
            document.querySelectorAll('.tab-btn').forEach(btn => {
                const active = btn.dataset.tab === tab;
                btn.className = active
                    ? 'tab-btn rounded-xl bg-teal-600 px-3.5 py-2 text-white'
                    : 'tab-btn rounded-xl bg-slate-100 px-3.5 py-2 text-slate-600 hover:bg-slate-200';
            });

            document.getElementById('sec-darurat').style.display = (tab === 'all' || tab === 'darurat') ? 'block' : 'none';
            document.getElementById('sec-atribut').style.display = (tab === 'all' || tab === 'atribut') ? 'block' : 'none';
            document.getElementById('sec-p3k').style.display     = (tab === 'all' || tab === 'p3k')     ? 'block' : 'none';
        }

        document.getElementById('searchEdukasi')?.addEventListener('input', function (e) {
            const q = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.edu-card').forEach(card => {
                card.style.display = card.innerText.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    </script>
</x-app-layout>
