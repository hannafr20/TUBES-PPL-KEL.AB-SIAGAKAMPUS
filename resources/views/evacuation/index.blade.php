<x-siaga-layout title="Rute Evakuasi" breadcrumb="Rute Evakuasi" active-route="evacuation.index">
    @php
        $statusBadge = [
            'aktif' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'waspada' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'ditutup' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        ];
        $isAdmin = Auth::user()?->hasRole('admin') ?? false;
    @endphp

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">PBI-07 · Pusat Operasi</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Manajemen rute evakuasi</h1>
            <p class="mt-1.5 max-w-2xl text-[15px] leading-relaxed text-slate-500">
                Temukan jalur aman menuju titik kumpul dan hindari zona genangan berisiko tinggi di lingkungan kampus.
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            @if ($isAdmin)
                <button type="button"
                        onclick="document.getElementById('form-tambah-rute').open = true; document.getElementById('form-tambah-rute').scrollIntoView({behavior: 'smooth'});"
                        class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                    <i data-lucide="plus" class="h-4 w-4"></i> Tambah rute evakuasi
                </button>
            @endif
        </div>
    </div>

    {{-- KPI Cards --}}
    <section class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Total rute evakuasi</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-teal-50 text-teal-600"><i data-lucide="route" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['total'] }}</p>
            <p class="mt-1.5 text-sm text-slate-500">jalur resmi terdaftar</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Rute aktif &amp; siap</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="shield-check" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['active'] }}</p>
            <p class="mt-1.5 text-sm text-slate-500">jalur aman dilalui saat ini</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Titik kumpul aman</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-50 text-indigo-600"><i data-lucide="flag" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['assembly_points'] }}</p>
            <p class="mt-1.5 text-sm text-slate-500">lokasi evakuasi tujuan</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Zona bahaya dihindari</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-rose-50 text-rose-600"><i data-lucide="triangle-alert" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['avoided_zones'] }}</p>
            <p class="mt-1.5 text-sm text-slate-500">zona risiko tinggi/siaga</p>
        </div>
    </section>

    {{-- Kalkulator & Peta Rute --}}
    <section class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Peta jalur evakuasi &amp; zona bahaya</h2>
                    <p class="text-sm text-slate-500">Garis jalur evakuasi (hijau/kuning) dan radius zona banjir (merah)</p>
                </div>
            </div>
            <div id="evacuationMap" class="relative z-0 isolate mt-4 h-80 w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-100"></div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900">Kalkulator rute aman</h2>
            <p class="text-sm text-slate-500">Hitung jarak, estimasi waktu, dan cek potensi zona banjir</p>

            <form method="GET" action="{{ route('evacuation.calculate') }}" class="mt-5 space-y-4">
                <div>
                    <label for="calc_route_id" class="block text-xs font-semibold text-slate-600">Pilih rute kampus</label>
                    <select id="calc_route_id" name="route_id" required
                            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                        <option value="">-- Pilih jalur evakuasi --</option>
                        @foreach ($routes as $r)
                            <option value="{{ $r->id }}" @selected(($calculation['route_id'] ?? null) === $r->id)>
                                {{ $r->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                    <i data-lucide="compass" class="h-4 w-4"></i> Hitung rute aman
                </button>
            </form>

            @if ($calculation)
                <div id="hasil-kalkulasi" class="mt-5 rounded-2xl border {{ $calculation['safety'] === 'aman' ? 'border-emerald-200 bg-emerald-50/70' : 'border-amber-200 bg-amber-50/70' }} p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider {{ $calculation['safety'] === 'aman' ? 'text-emerald-700' : 'text-amber-700' }}">
                            Status: {{ ucfirst($calculation['safety']) }}
                        </span>
                        <span class="text-xs font-semibold text-slate-600">
                            {{ $calculation['distance_meters'] }} m · ~{{ $calculation['estimated_minutes'] }} menit
                        </span>
                    </div>
                    <p class="mt-2 text-sm font-bold text-slate-800">
                        {{ $calculation['origin_name'] }} &rarr; {{ $calculation['destination_name'] }}
                    </p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $calculation['recommendation'] }}</p>

                    @if (! empty($calculation['avoided_zones']))
                        <div class="mt-3 border-t border-amber-200 pt-2">
                            <p class="text-[11px] font-semibold text-amber-800">Zona rawan di dekat jalur:</p>
                            <ul class="mt-1 space-y-1 text-xs text-amber-900">
                                @foreach ($calculation['avoided_zones'] as $az)
                                    <li>• {{ $az['name'] }} ({{ $az['water_level_cm'] }} cm · {{ $az['risk_level'] }})</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    {{-- Form Tambah Rute (Khusus Admin) --}}
    @if ($isAdmin)
        <details id="form-tambah-rute" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" @if ($errors->any()) open @endif>
            <summary class="cursor-pointer list-none text-sm font-bold text-teal-700 flex items-center gap-2">
                <i data-lucide="plus-circle" class="h-4 w-4"></i>
                <span>Tambah rute evakuasi baru</span>
            </summary>
            <form method="POST" action="{{ route('admin.evacuation.store') }}" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @csrf
                <div class="sm:col-span-2">
                    <label for="route_name" class="block text-xs font-semibold text-slate-600">Nama Rute Evakuasi *</label>
                    <input id="route_name" name="name" type="text" value="{{ old('name') }}" required placeholder="Contoh: Rute FKB ke Lapangan Utama"
                           class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div>
                    <label for="route_status" class="block text-xs font-semibold text-slate-600">Status Jalur *</label>
                    <select id="route_status" name="status" required
                            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" @selected(old('status', 'aktif') === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="origin_name" class="block text-xs font-semibold text-slate-600">Titik Asal *</label>
                    <input id="origin_name" name="origin_name" type="text" value="{{ old('origin_name') }}" required placeholder="Gedung FKB"
                           class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div>
                    <label for="origin_lat" class="block text-xs font-semibold text-slate-600">Latitude Asal *</label>
                    <input id="origin_lat" name="origin_lat" type="number" step="0.0000001" value="{{ old('origin_lat', -6.9735000) }}" required
                           class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div>
                    <label for="origin_lng" class="block text-xs font-semibold text-slate-600">Longitude Asal *</label>
                    <input id="origin_lng" name="origin_lng" type="number" step="0.0000001" value="{{ old('origin_lng', 107.6302000) }}" required
                           class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div>
                    <label for="destination_name" class="block text-xs font-semibold text-slate-600">Titik Kumpul Tujuan *</label>
                    <input id="destination_name" name="destination_name" type="text" value="{{ old('destination_name') }}" required placeholder="Gedung Bangkit"
                           class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div>
                    <label for="destination_lat" class="block text-xs font-semibold text-slate-600">Latitude Tujuan *</label>
                    <input id="destination_lat" name="destination_lat" type="number" step="0.0000001" value="{{ old('destination_lat', -6.9718000) }}" required
                           class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div>
                    <label for="destination_lng" class="block text-xs font-semibold text-slate-600">Longitude Tujuan *</label>
                    <input id="destination_lng" name="destination_lng" type="number" step="0.0000001" value="{{ old('destination_lng', 107.6313000) }}" required
                           class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label for="notes" class="block text-xs font-semibold text-slate-600">Panduan / Catatan Jalur</label>
                    <textarea id="notes" name="notes" rows="2" placeholder="Arahkan melewati trotoar tinggi dan tangga darurat..."
                              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">{{ old('notes') }}</textarea>
                </div>
                <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                        <i data-lucide="save" class="h-4 w-4"></i> Simpan rute evakuasi
                    </button>
                </div>
            </form>
        </details>
    @endif

    {{-- Daftar Rute Evakuasi --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar jalur evakuasi kampus</h2>
                <p class="text-sm text-slate-500">Jalur resmi menuju titik kumpul yang diperbarui oleh tim lapangan</p>
            </div>
            <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-1 text-xs font-semibold">
                <a href="{{ route('evacuation.index') }}"
                   class="rounded-lg px-3 py-1.5 {{ $statusFilter === '' ? 'bg-teal-600 text-white' : 'text-slate-600 hover:bg-white' }}">Semua</a>
                @foreach ($statuses as $st)
                    <a href="{{ route('evacuation.index', ['status' => $st]) }}"
                       class="rounded-lg px-3 py-1.5 {{ $statusFilter === $st ? 'bg-teal-600 text-white' : 'text-slate-600 hover:bg-white' }}">{{ ucfirst($st) }}</a>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Rute Evakuasi</th>
                        <th class="px-6 py-3">Asal &rarr; Titik Kumpul</th>
                        <th class="px-6 py-3">Jarak &amp; Waktu</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($routes as $evacRoute)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">{{ $evacRoute->name }}</p>
                                @if ($evacRoute->notes)
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $evacRoute->notes }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600">
                                <span class="font-semibold text-slate-800">{{ $evacRoute->origin_name }}</span>
                                <span class="mx-1 text-slate-400">&rarr;</span>
                                <span class="font-semibold text-teal-700">{{ $evacRoute->destination_name }}</span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs font-semibold tabular-nums text-slate-700">
                                {{ $evacRoute->distance_meters }} m
                                <span class="block font-normal text-slate-400">~{{ $evacRoute->estimated_minutes }} menit jalan kaki</span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusBadge[$evacRoute->status] ?? 'bg-slate-50 text-slate-600 ring-slate-500/20' }}">
                                    {{ ucfirst($evacRoute->status) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('evacuation.calculate', ['route_id' => $evacRoute->id]) }}"
                                       class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-teal-700 hover:bg-teal-50">
                                        Evaluasi
                                    </a>
                                    @if ($isAdmin)
                                        <details class="inline-block text-left">
                                            <summary class="cursor-pointer list-none rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Ubah
                                            </summary>
                                            <div class="mt-2 w-80 whitespace-normal rounded-2xl border border-slate-200 bg-white p-4 shadow-lg">
                                                <form method="POST" action="{{ route('admin.evacuation.update', $evacRoute) }}" class="space-y-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Nama Rute</label>
                                                        <input name="name" type="text" value="{{ $evacRoute->name }}" required
                                                               class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Status Jalur</label>
                                                        <select name="status" class="mt-1 w-full rounded-lg border border-slate-200 px-2 py-1.5 text-xs">
                                                            @foreach ($statuses as $st)
                                                                <option value="{{ $st }}" @selected($evacRoute->status === $st)>{{ ucfirst($st) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Titik Asal</label>
                                                        <input name="origin_name" type="text" value="{{ $evacRoute->origin_name }}" required
                                                               class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-600">Lat Asal</label>
                                                            <input name="origin_lat" type="number" step="0.0000001" value="{{ $evacRoute->origin_lat }}" required
                                                                   class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-600">Lng Asal</label>
                                                            <input name="origin_lng" type="number" step="0.0000001" value="{{ $evacRoute->origin_lng }}" required
                                                                   class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Titik Kumpul Tujuan</label>
                                                        <input name="destination_name" type="text" value="{{ $evacRoute->destination_name }}" required
                                                               class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-600">Lat Tujuan</label>
                                                            <input name="destination_lat" type="number" step="0.0000001" value="{{ $evacRoute->destination_lat }}" required
                                                                   class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-600">Lng Tujuan</label>
                                                            <input name="destination_lng" type="number" step="0.0000001" value="{{ $evacRoute->destination_lng }}" required
                                                                   class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Catatan Jalur</label>
                                                        <textarea name="notes" rows="2" class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">{{ $evacRoute->notes }}</textarea>
                                                    </div>
                                                    <button type="submit" class="w-full rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-700">
                                                        Simpan perubahan
                                                    </button>
                                                </form>
                                            </div>
                                        </details>

                                        <form method="POST" action="{{ route('admin.evacuation.destroy', $evacRoute) }}" onsubmit="return confirm('Hapus rute evakuasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada rute evakuasi terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-slot:scripts>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const mapEl = document.getElementById('evacuationMap');
                if (!mapEl || typeof L === 'undefined') return;

                const routes = @json($routes);
                const hazards = @json($highRiskZones);
                const routeColors = { aktif: '#0d9488', waspada: '#d97706', ditutup: '#e11d48' };
                const map = L.map('evacuationMap').setView([-6.9735, 107.6312], 16);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                hazards.forEach((z) => {
                    L.circle([z.latitude, z.longitude], {
                        color: '#e11d48',
                        fillColor: '#e11d48',
                        fillOpacity: 0.2,
                        radius: z.radius_meters || 100
                    }).addTo(map).bindPopup(`<strong>Zona Bahaya: ${z.name}</strong><br>Tinggi air: ${z.water_level_cm} cm`);
                });

                routes.forEach((r) => {
                    const color = routeColors[r.status] || '#0d9488';
                    L.polyline([[r.origin_lat, r.origin_lng], [r.destination_lat, r.destination_lng]], {
                        color,
                        weight: 4,
                        dashArray: r.status === 'ditutup' ? '6, 8' : null
                    }).addTo(map).bindPopup(`<strong>${r.name}</strong><br>${r.origin_name} &rarr; ${r.destination_name}`);

                    L.circleMarker([r.destination_lat, r.destination_lng], {
                        radius: 6,
                        color: '#0f766e',
                        fillColor: '#14b8a6',
                        fillOpacity: 0.9
                    }).addTo(map).bindPopup(`Titik Kumpul: ${r.destination_name}`);
                });
            });
        </script>
    </x-slot:scripts>
</x-siaga-layout>
