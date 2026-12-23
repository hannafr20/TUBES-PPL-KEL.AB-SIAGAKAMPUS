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
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-6 space-y-8">
        <!-- Search & Filter Tabs -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2 text-xs font-bold">
                <button type="button" onclick="filterTab('all')" data-tab="all" class="tab-btn px-3.5 py-2 rounded-xl bg-emerald-600 text-white cursor-pointer">
                    Semua Materi
                </button>
                <button type="button" onclick="filterTab('darurat')" data-tab="darurat" class="tab-btn px-3.5 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 cursor-pointer">
                    📞 Nomor Darurat
                </button>
                <button type="button" onclick="filterTab('atribut')" data-tab="atribut" class="tab-btn px-3.5 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 cursor-pointer">
                    🎒 Penggunaan Atribut
                </button>
                <button type="button" onclick="filterTab('p3k')" data-tab="p3k" class="tab-btn px-3.5 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 cursor-pointer">
                    🩺 Pertolongan Pertama
                </button>
            </div>
            <input type="text" id="searchEdukasi" placeholder="Cari nomor darurat, perahu karet, pingsan, frostbite..."
                class="w-full md:w-80 bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
        </div>

        <!-- SECTION 1: NOMOR DARURAT BENCANA -->
        <section id="sec-darurat" class="edu-section space-y-4">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 text-[10px] font-bold uppercase bg-red-600/20 text-red-400 border border-red-500/30 rounded-full">Darurat</span>
                <h2 class="text-lg font-extrabold text-white">📞 Nomor-Nomor Darurat Terkait Bencana</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                @foreach ($emergencyNumbers as $em)
                    <div class="edu-card bg-slate-900 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between gap-3 hover:border-red-500/50 transition">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-red-400">{{ $em['kategori'] }}</span>
                            <h3 class="font-bold text-sm text-white mt-0.5">{{ $em['nama'] }}</h3>
                            <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">{{ $em['deskripsi'] }}</p>
                        </div>
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', $em['nomor']) }}"
                           class="mt-1 w-full py-2 px-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-extrabold text-sm text-center transition flex items-center justify-center gap-2">
                            <span>📲</span>
                            <span>{{ $em['nomor'] }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- SECTION 2: PENGGUNAAN & PEMANFAATAN ATRIBUT -->
        <section id="sec-atribut" class="edu-section space-y-4">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 text-[10px] font-bold uppercase bg-blue-600/20 text-blue-400 border border-blue-500/30 rounded-full">Atribut</span>
                <h2 class="text-lg font-extrabold text-white">🎒 Penggunaan & Pemanfaatan Atribut</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($attributeGuides as $attr)
                    <div class="edu-card bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-3 hover:border-blue-500/50 transition">
                        <div class="flex items-center gap-2.5">
                            <span class="text-2xl">{{ $attr['ikon'] }}</span>
                            <h3 class="font-extrabold text-base text-white">{{ $attr['nama'] }}</h3>
                        </div>
                        <p class="text-xs text-blue-300 bg-blue-950/50 border border-blue-900/50 rounded-xl p-2.5">
                            <strong>Fungsi:</strong> {{ $attr['fungsi'] }}
                        </p>
                        <div>
                            <p class="text-xs font-bold text-slate-300 mb-1.5">Cara Penggunaan & Pemanfaatan:</p>
                            <ol class="list-decimal list-inside space-y-1 text-xs text-slate-300 leading-relaxed">
                                @foreach ($attr['langkah'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- SECTION 3: PERTOLONGAN PERTAMA -->
        <section id="sec-p3k" class="edu-section space-y-4">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 text-[10px] font-bold uppercase bg-emerald-600/20 text-emerald-400 border border-emerald-500/30 rounded-full">First Aid</span>
                <h2 class="text-lg font-extrabold text-white">🩺 Pertolongan Pertama</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($firstAidGuides as $fa)
                    <div class="edu-card bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-3 hover:border-emerald-500/50 transition">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-extrabold text-base text-white">{{ $fa['kondisi'] }}</h3>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-slate-800 text-emerald-400 border border-slate-700">
                                {{ $fa['tingkat'] }}
                            </span>
                        </div>
                        <p class="text-xs text-amber-300 bg-amber-950/30 border border-amber-900/40 rounded-xl p-2.5">
                            <strong>Tanda / Gejala:</strong> {{ $fa['gejala'] }}
                        </p>
                        <div>
                            <p class="text-xs font-bold text-slate-300 mb-1.5">Langkah Pertolongan Pertama:</p>
                            <ol class="list-decimal list-inside space-y-1 text-xs text-slate-300 leading-relaxed">
                                @foreach ($fa['langkah'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    <script>
        function filterTab(tab) {
            document.querySelectorAll('.tab-btn').forEach(btn => {
                const active = btn.dataset.tab === tab;
                btn.className = active
                    ? 'tab-btn px-3.5 py-2 rounded-xl bg-emerald-600 text-white cursor-pointer'
                    : 'tab-btn px-3.5 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 cursor-pointer';
            });

            document.getElementById('sec-darurat').style.display = (tab === 'all' || tab === 'darurat') ? 'block' : 'none';
            document.getElementById('sec-atribut').style.display = (tab === 'all' || tab === 'atribut') ? 'block' : 'none';
            document.getElementById('sec-p3k').style.display     = (tab === 'all' || tab === 'p3k')     ? 'block' : 'none';
        }

        document.getElementById('searchEdukasi').addEventListener('input', function (e) {
            const q = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.edu-card').forEach(card => {
                card.style.display = card.innerText.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    </script>
</body>
</html>