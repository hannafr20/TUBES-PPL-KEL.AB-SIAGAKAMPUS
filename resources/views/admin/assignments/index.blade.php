<x-siaga-layout title="Penugasan Tim Lapangan" breadcrumb="Penugasan Tim Lapangan" active-route="admin.assignments.index">
    @php
        $priorityBadge = [
            'rendah' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'sedang' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'tinggi' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
            'darurat' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        ];
        $statusBadge = [
            'ditugaskan' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'berangkat' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            'ditangani' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
            'selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'dibatalkan' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        ];
    @endphp

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">PBI-08 · Administrasi &amp; Keamanan</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Penugasan tim lapangan (SAR)</h1>
            <p class="mt-1.5 max-w-2xl text-[15px] leading-relaxed text-slate-500">
                Tugaskan akun petugas tertentu ke lokasi terdampak banjir untuk melakukan penanggulangan bencana dan pantau progresnya.
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('assignments.mine') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                <i data-lucide="clipboard-list" class="h-4 w-4"></i> Tugas saya
            </a>
            <button type="button"
                    onclick="document.getElementById('form-tambah-penugasan').open = true; document.getElementById('form-tambah-penugasan').scrollIntoView({behavior: 'smooth'});"
                    class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                <i data-lucide="user-plus" class="h-4 w-4"></i> Tugaskan tim SAR
            </button>
        </div>
    </div>

    {{-- KPI Cards --}}
    <section class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Total penugasan</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-teal-50 text-teal-600"><i data-lucide="users" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['total'] }}</p>
            <p class="mt-1.5 text-sm text-slate-500">tugas tercatat di sistem</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Sedang aktif</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-50 text-indigo-600"><i data-lucide="activity" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['active'] }}</p>
            <p class="mt-1.5 text-sm text-slate-500">ditugaskan / berangkat / ditangani</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Prioritas tinggi &amp; darurat</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-rose-50 text-rose-600"><i data-lucide="siren" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['urgent'] }}</p>
            <p class="mt-1.5 text-sm text-slate-500">membutuhkan respons cepat</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500">Penugasan selesai</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="check-circle-2" class="h-5 w-5"></i></span>
            </div>
            <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $stats['completed'] }}</p>
            <p class="mt-1.5 text-sm text-slate-500">penanganan tuntas</p>
        </div>
    </section>

    {{-- Form Tugaskan Akun --}}
    <details id="form-tambah-penugasan" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" @if ($errors->any()) open @endif>
        <summary class="flex cursor-pointer list-none items-center gap-2 text-sm font-bold text-teal-700">
            <i data-lucide="plus-circle" class="h-4 w-4"></i>
            <span>Tugaskan akun untuk penanggulangan bencana</span>
        </summary>
        <form method="POST" action="{{ route('admin.assignments.store') }}" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @csrf
            <div>
                <label for="sar_code" class="block text-xs font-semibold text-slate-600">Kode Tugas</label>
                <input id="sar_code" name="code" type="text" value="{{ old('code') }}" placeholder="SAR-05"
                       class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label for="sar_title" class="block text-xs font-semibold text-slate-600">Judul Penugasan *</label>
                <input id="sar_title" name="title" type="text" value="{{ old('title') }}" required placeholder="Contoh: Evakuasi Genangan Parkir Utara"
                       class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>
            <div>
                <label for="sar_assignee_id" class="block text-xs font-semibold text-slate-600">Pilih Akun Petugas *</label>
                <select id="sar_assignee_id" name="assignee_id" required
                        class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    <option value="">-- Pilih akun petugas --</option>
                    @foreach ($users as $account)
                        @php $roleName = $account->roles->first()?->name ?? 'pengguna'; @endphp
                        <option value="{{ $account->id }}" @selected((string) old('assignee_id') === (string) $account->id)>
                            {{ $account->name }} ({{ $roleName }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sar_location_name" class="block text-xs font-semibold text-slate-600">Lokasi Penanggulangan *</label>
                <input id="sar_location_name" name="location_name" type="text" value="{{ old('location_name') }}" required placeholder="Contoh: Area Parkir Utara"
                       class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>
            <div>
                <label for="sar_priority" class="block text-xs font-semibold text-slate-600">Prioritas *</label>
                <select id="sar_priority" name="priority" required
                        class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    @foreach ($priorities as $prio)
                        <option value="{{ $prio }}" @selected(old('priority', 'tinggi') === $prio)>{{ ucfirst($prio) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sar_status" class="block text-xs font-semibold text-slate-600">Status Awal *</label>
                <select id="sar_status" name="status" required
                        class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" @selected(old('status', 'ditugaskan') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sar_flood_zone_id" class="block text-xs font-semibold text-slate-600">Zona Banjir Terkait (Opsional)</label>
                <select id="sar_flood_zone_id" name="flood_zone_id"
                        class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    <option value="">-- Tidak ditautkan --</option>
                    @foreach ($floodZones as $zone)
                        <option value="{{ $zone->id }}" @selected((string) old('flood_zone_id') === (string) $zone->id)>
                            {{ $zone->area_code ? $zone->area_code.' · ' : '' }}{{ $zone->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sar_report_id" class="block text-xs font-semibold text-slate-600">Laporan Banjir Terkait (Opsional)</label>
                <select id="sar_report_id" name="report_id"
                        class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    <option value="">-- Tidak ditautkan --</option>
                    @foreach ($reports as $rep)
                        <option value="{{ $rep->id }}" @selected((string) old('report_id') === (string) $rep->id)>
                            #{{ $rep->id }} · {{ $rep->lokasi ?? 'Laporan Banjir' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <label for="sar_instructions" class="block text-xs font-semibold text-slate-600">Instruksi Penanggulangan Bencana</label>
                <textarea id="sar_instructions" name="instructions" rows="2" placeholder="Tuliskan langkah penanganan, peralatan yang dibawa, atau kontak koordinasi..."
                          class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">{{ old('instructions') }}</textarea>
            </div>
            <div class="flex justify-end sm:col-span-2 lg:col-span-3">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                    <i data-lucide="send" class="h-4 w-4"></i> Simpan penugasan
                </button>
            </div>
        </form>
    </details>

    {{-- Tabel & Filter Penugasan --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-100 px-6 py-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar penugasan tim lapangan</h2>
                <p class="text-sm text-slate-500">Menampilkan {{ $assignments->count() }} penugasan SAR kampus</p>
            </div>
            <form method="GET" action="{{ route('admin.assignments.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari tugas atau lokasi..."
                       class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                <select name="assignee_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    <option value="">Semua petugas</option>
                    @foreach ($users as $account)
                        <option value="{{ $account->id }}" @selected($filters['assignee_id'] === (string) $account->id)>{{ $account->name }}</option>
                    @endforeach
                </select>
                <select name="priority" class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    <option value="">Semua prioritas</option>
                    @foreach ($priorities as $prio)
                        <option value="{{ $prio }}" @selected($filters['priority'] === $prio)>{{ ucfirst($prio) }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" @selected($filters['status'] === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Filter</button>
                @if ($filters['search'] !== '' || $filters['status'] !== '' || $filters['priority'] !== '' || $filters['assignee_id'] !== '')
                    <a href="{{ route('admin.assignments.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Penugasan &amp; Lokasi</th>
                        <th class="px-6 py-3">Akun Petugas</th>
                        <th class="px-6 py-3">Prioritas</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($assignments as $item)
                        @php
                            $assigneeName = $item->assignee?->name ?? 'Tidak diketahui';
                            $assigneeInitial = collect(explode(' ', trim($assigneeName)))->filter()->take(2)
                                ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                            $assigneeRole = $item->assignee?->roles->first()?->name ?? 'pengguna';
                        @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    @if ($item->code)
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-600">{{ $item->code }}</span>
                                    @endif
                                    <span class="font-semibold text-slate-800">{{ $item->title }}</span>
                                </div>
                                <p class="mt-1 flex items-center gap-1 text-xs text-slate-500">
                                    <i data-lucide="map-pin" class="h-3 w-3 text-teal-600"></i> {{ $item->location_name }}
                                    @if ($item->floodZone)
                                        <span class="ml-1 rounded-full bg-teal-50 px-2 py-0.5 text-[11px] font-medium text-teal-700">Zona: {{ $item->floodZone->name }}</span>
                                    @endif
                                </p>
                                @if ($item->instructions)
                                    <p class="mt-1 text-xs text-slate-500">{{ $item->instructions }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-9 w-9 place-items-center rounded-full bg-teal-50 text-xs font-bold text-teal-700">{{ $assigneeInitial }}</span>
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $assigneeName }}</p>
                                        <p class="text-xs capitalize text-slate-500">{{ $assigneeRole }} · {{ $item->assignee?->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $priorityBadge[$item->priority] ?? 'bg-slate-50 text-slate-600 ring-slate-500/20' }}">
                                    {{ ucfirst($item->priority) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <form method="POST" action="{{ route('admin.assignments.status', $item) }}" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusBadge[$item->status] ?? 'bg-slate-50 text-slate-600 ring-slate-500/20' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                    <select name="status" onchange="this.form.submit()" aria-label="Ubah status {{ $item->title }}"
                                            class="rounded-lg border border-slate-200 px-2 py-1 text-xs text-slate-600 focus:border-teal-500 focus:outline-none">
                                        @foreach ($statuses as $st)
                                            <option value="{{ $st }}" @selected($item->status === $st)>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <details class="inline-block text-left">
                                        <summary class="cursor-pointer list-none rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Ubah
                                        </summary>
                                        <div class="mt-2 w-80 whitespace-normal rounded-2xl border border-slate-200 bg-white p-4 shadow-lg">
                                            <form method="POST" action="{{ route('admin.assignments.update', $item) }}" class="space-y-3">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="code" value="{{ $item->code }}">
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600">Judul Penugasan</label>
                                                    <input name="title" type="text" value="{{ $item->title }}" required
                                                           class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600">Akun Petugas</label>
                                                    <select name="assignee_id" required class="mt-1 w-full rounded-lg border border-slate-200 px-2 py-1.5 text-xs">
                                                        @foreach ($users as $account)
                                                            <option value="{{ $account->id }}" @selected($item->assignee_id === $account->id)>{{ $account->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600">Lokasi</label>
                                                    <input name="location_name" type="text" value="{{ $item->location_name }}" required
                                                           class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                                                </div>
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Prioritas</label>
                                                        <select name="priority" class="mt-1 w-full rounded-lg border border-slate-200 px-2 py-1.5 text-xs">
                                                            @foreach ($priorities as $prio)
                                                                <option value="{{ $prio }}" @selected($item->priority === $prio)>{{ ucfirst($prio) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600">Status</label>
                                                        <select name="status" class="mt-1 w-full rounded-lg border border-slate-200 px-2 py-1.5 text-xs">
                                                            @foreach ($statuses as $st)
                                                                <option value="{{ $st }}" @selected($item->status === $st)>{{ ucfirst($st) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600">Zona Banjir</label>
                                                    <select name="flood_zone_id" class="mt-1 w-full rounded-lg border border-slate-200 px-2 py-1.5 text-xs">
                                                        <option value="">-- Tidak ditautkan --</option>
                                                        @foreach ($floodZones as $zone)
                                                            <option value="{{ $zone->id }}" @selected($item->flood_zone_id === $zone->id)>{{ $zone->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-600">Instruksi</label>
                                                    <textarea name="instructions" rows="2" class="mt-1 w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">{{ $item->instructions }}</textarea>
                                                </div>
                                                <button type="submit" class="w-full rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-700">
                                                    Simpan perubahan
                                                </button>
                                            </form>
                                        </div>
                                    </details>

                                    <form method="POST" action="{{ route('admin.assignments.destroy', $item) }}" onsubmit="return confirm('Hapus penugasan ini?')">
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
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada penugasan tim lapangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-siaga-layout>
