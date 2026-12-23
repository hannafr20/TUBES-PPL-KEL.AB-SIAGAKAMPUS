<x-siaga-layout title="Zona Rawan Banjir" breadcrumb="Zona Rawan" active-route="admin.zones.index">
    @php
        $riskBadge = [
            'rendah' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'sedang' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'tinggi' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
            'kritis' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        ];
        $statusBadge = [
            'aman' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'waspada' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'siaga' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
            'awas' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        ];
    @endphp

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">PBI-02 · Administrasi &amp; Keamanan</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Manajemen zona banjir</h1>
            <p class="mt-1.5 max-w-2xl text-[15px] leading-relaxed text-slate-500">
                Kelola pemetaan titik rawan genangan, tinggi muka air, tingkat risiko, dan status siaga di area kampus.
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.zones.export.csv') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                <i data-lucide="download" class="h-4 w-4"></i> Ekspor CSV
            </a>
            <button type="button"
                    onclick="document.getElementById('form-tambah-zona').open = true; document.getElementById('form-tambah-zona').scrollIntoView({behavior: 'smooth'});"
                    class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                <i data-lucide="plus" class="h-4 w-4"></i> Tambah zona banjir
            </button>
        </div>
    </div>

    {{-- KPI Cards --}}
    <section class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Total zona rawan</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-teal-50 text-teal-600"><i data-lucide="map-pinned" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['total'] }}</p>
            <p class="mt-1.5 text-sm text-slate-500">titik pantau terdaftar</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Risiko tinggi &amp; kritis</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-rose-50 text-rose-600"><i data-lucide="triangle-alert" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['high_risk'] }}</p>
            <p class="mt-1.5 text-sm text-slate-500">zona perlu perhatian khusus</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Status siaga &amp; awas</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="siren" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['alert_count'] }}</p>
            <p class="mt-1.5 text-sm text-slate-500">zona dalam pemantauan aktif</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Rata-rata tinggi air</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-sky-50 text-sky-600"><i data-lucide="waves" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['avg_water_cm'] }} <span class="text-lg font-semibold text-slate-400">cm</span></p>
            <p class="mt-1.5 text-sm text-slate-500">ketinggian rata-rata seluruh zona</p>
        </div>
    </section>

    {{-- Peta Sebaran Zona --}}
    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-slate-900">Peta sebaran zona banjir kampus</h2>
                <p class="text-sm text-slate-500">Radius terdampak dan tingkat risiko genangan di Telkom University</p>
            </div>
            <div class="flex flex-wrap gap-2 text-xs font-semibold">
                <span class="rounded-full bg-rose-50 px-2.5 py-1 text-rose-700 ring-1 ring-inset ring-rose-600/20">Kritis</span>
                <span class="rounded-full bg-orange-50 px-2.5 py-1 text-orange-700 ring-1 ring-inset ring-orange-600/20">Tinggi</span>
                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-amber-700 ring-1 ring-inset ring-amber-600/20">Sedang</span>
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Rendah</span>
            </div>
        </div>
        <div id="floodZoneMap" class="relative z-0 isolate mt-4 h-72 w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-100"></div>
    </section>

    {{-- Form Tambah Zona --}}
    <details id="form-tambah-zona" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" @if ($errors->any()) open @endif>
        <summary class="cursor-pointer list-none text-sm font-bold text-teal-700 flex items-center gap-2">
            <i data-lucide="plus-circle" class="h-4 w-4"></i>
            <span>Tambah zona banjir baru</span>
        </summary>
        <form method="POST" action="{{ route('admin.zones.store') }}" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @csrf
            <div>
                <label for="area_code" class="block text-xs font-semibold text-slate-600">Kode Area</label>
                <input id="area_code" name="area_code" type="text" value="{{ old('area_code') }}" placeholder="ZN-06"
                       class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label for="name" class="block text-xs font-semibold text-slate-600">Nama Zona Banjir *</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="Contoh: Simpang Gedung FKB"
                       class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>
            <div>
                <label for="risk_level" class="block text-xs font-semibold text-slate-600">Tingkat Risiko *</label>
                <select id="risk_level" name="risk_level" required
                        class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    @foreach ($riskLevels as $level)
                        <option value="{{ $level }}" @selected(old('risk_level', 'sedang') === $level)>{{ ucfirst($level) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block text-xs font-semibold text-slate-600">Status Siaga *</label>
                <select id="status" name="status" required
                        class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" @selected(old('status', 'waspada') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="water_level_cm" class="block text-xs font-semibold text-slate-600">Tinggi Air (cm) *</label>
                <input id="water_level_cm" name="water_level_cm" type="number" min="0" max="1000" value="{{ old('water_level_cm', 20) }}" required
                       class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>
            <div>
                <label for="latitude" class="block text-xs font-semibold text-slate-600">Latitude *</label>
                <input id="latitude" name="latitude" type="number" step="0.0000001" value="{{ old('latitude', -6.9735000) }}" required
                       class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>
            <div>
                <label for="longitude" class="block text-xs font-semibold text-slate-600">Longitude *</label>
                <input id="longitude" name="longitude" type="number" step="0.0000001" value="{{ old('longitude', 107.6308000) }}" required
                       class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>
            <div>
                <label for="radius_meters" class="block text-xs font-semibold text-slate-600">Radius Terdampak (m) *</label>
                <input id="radius_meters" name="radius_meters" type="number" min="10" max="5000" value="{{ old('radius_meters', 120) }}" required
                       class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <label for="description" class="block text-xs font-semibold text-slate-600">Keterangan / Kondisi Lapangan</label>
                <textarea id="description" name="description" rows="2" placeholder="Catatan kondisi drainase atau dampak akses jalan..."
                          class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">{{ old('description') }}</textarea>
            </div>
            <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                    <i data-lucide="save" class="h-4 w-4"></i> Simpan zona banjir
                </button>
            </div>
        </form>
    </details>

    {{-- Tabel & Filter Zona --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-100 px-6 py-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar zona banjir</h2>
                <p class="text-sm text-slate-500">Menampilkan {{ $zones->count() }} zona rawan genangan</p>
            </div>
            <form method="GET" action="{{ route('admin.zones.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama atau kode..."
                       class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                <select name="risk_level" class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    <option value="">Semua risiko</option>
                    @foreach ($riskLevels as $level)
                        <option value="{{ $level }}" @selected($filters['risk_level'] === $level)>Risiko {{ ucfirst($level) }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" @selected($filters['status'] === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Filter</button>
                @if ($filters['search'] !== '' || $filters['risk_level'] !== '' || $filters['status'] !== '')
                    <a href="{{ route('admin.zones.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Zona</th>
                        <th class="px-6 py-3">Risiko</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Tinggi Air</th>
                        <th class="hidden px-6 py-3 md:table-cell">Koordinat &amp; Radius</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($zones as $zone)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    @if ($zone->area_code)
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-600">{{ $zone->area_code }}</span>
                                    @endif
                                    <span class="font-semibold text-slate-800">{{ $zone->name }}</span>
                                </div>
                                @if ($zone->description)
                                    <p class="mt-1 text-xs text-slate-500">{{ $zone->description }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $riskBadge[$zone->risk_level] ?? 'bg-slate-50 text-slate-600 ring-slate-500/20' }}">
                                    {{ ucfirst($zone->risk_level) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusBadge[$zone->status] ?? 'bg-slate-50 text-slate-600 ring-slate-500/20' }}">
                                    {{ ucfirst($zone->status) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 font-semibold tabular-nums text-slate-800">
                                {{ $zone->water_level_cm }} cm
                            </td>
                            <td class="hidden whitespace-nowrap px-6 py-4 text-xs text-slate-500 md:table-cell">
                                {{ number_format($zone->latitude, 5) }}, {{ number_format($zone->longitude, 5) }}
                                <span class="block text-slate-400">Radius {{ $zone->radius_meters }} m</span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <details class="inline-block text-left">
                                        <summary class="cursor-pointer list-none rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Ubah
                                        </summary>
                                        <div class="mt-2 w-80 whitespace-normal rounded-2xl border border-slate-200 bg-white p-4 shadow-lg">
                                            <form method="POST" action="{{ route('admin.zones.update', $zone) }}" class="space-y-3">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="area_code" value="{{ $zone->area_code }}">
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600">Nama Zona</label>
                                                    <input name="name" type="text" value="{{ $zone->name }}" required
                                                           class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                </div>
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Risiko</label>
                                                        <select name="risk_level" class="mt-1 w-full rounded-lg border border-slate-200 px-2 py-1.5 text-xs">
                                                            @foreach ($riskLevels as $level)
                                                                <option value="{{ $level }}" @selected($zone->risk_level === $level)>{{ ucfirst($level) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Status</label>
                                                        <select name="status" class="mt-1 w-full rounded-lg border border-slate-200 px-2 py-1.5 text-xs">
                                                            @foreach ($statuses as $st)
                                                                <option value="{{ $st }}" @selected($zone->status === $st)>{{ ucfirst($st) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Tinggi Air (cm)</label>
                                                        <input name="water_level_cm" type="number" value="{{ $zone->water_level_cm }}" required
                                                               class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Radius (m)</label>
                                                        <input name="radius_meters" type="number" value="{{ $zone->radius_meters }}" required
                                                               class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Latitude</label>
                                                        <input name="latitude" type="number" step="0.0000001" value="{{ $zone->latitude }}" required
                                                               class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Longitude</label>
                                                        <input name="longitude" type="number" step="0.0000001" value="{{ $zone->longitude }}" required
                                                               class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                    </div>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600">Keterangan</label>
                                                    <textarea name="description" rows="2" class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">{{ $zone->description }}</textarea>
                                                </div>
                                                <button type="submit" class="w-full rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-700">
                                                    Simpan perubahan
                                                </button>
                                            </form>
                                        </div>
                                    </details>

                                    <form method="POST" action="{{ route('admin.zones.destroy', $zone) }}" onsubmit="return confirm('Hapus zona banjir ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">Belum ada data zona banjir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-slot:scripts>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const mapEl = document.getElementById('floodZoneMap');
                if (!mapEl || typeof L === 'undefined') return;

                const zones = @json($zones);
                const riskColors = { kritis: '#e11d48', tinggi: '#ea580c', sedang: '#d97706', rendah: '#059669' };
                const map = L.map('floodZoneMap').setView([-6.9735, 107.6312], 16);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                zones.forEach((z) => {
                    const color = riskColors[z.risk_level] || '#0d9488';
                    L.circle([z.latitude, z.longitude], {
                        color,
                        fillColor: color,
                        fillOpacity: 0.25,
                        radius: z.radius_meters || 100
                    }).addTo(map).bindPopup(
                        `<strong>${z.name}</strong><br>Risiko: ${z.risk_level} · Status: ${z.status}<br>Tinggi air: ${z.water_level_cm} cm`
                    );
                });
            });
        </script>
    </x-slot:scripts>
</x-siaga-layout>
