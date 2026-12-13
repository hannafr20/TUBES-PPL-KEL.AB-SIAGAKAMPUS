<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">PBI-09 · Pengelolaan</p>
            <h2 class="text-xl font-bold text-slate-800">Kontrol Zona Parkir</h2>
        </div>
    </x-slot>

    @php
        $badge = [
            'aman' => 'bg-emerald-100 text-emerald-800',
            'siaga' => 'bg-amber-100 text-amber-800',
            'tergenang' => 'bg-rose-100 text-rose-800',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs text-slate-500">Total zona</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">{{ $stats['zones'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs text-slate-500">Total kapasitas</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">{{ $stats['capacity'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs text-slate-500">Terisi</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">{{ $stats['occupied'] }}</p>
                </div>
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
                    <p class="text-xs text-rose-600">Zona tergenang</p>
                    <p class="mt-1 text-2xl font-bold text-rose-700">{{ $stats['flooded'] }}</p>
                </div>
            </div>

            {{-- Tambah zona --}}
            <details class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" @if ($errors->any()) open @endif>
                <summary class="cursor-pointer text-sm font-bold text-teal-700">+ Tambah zona parkir</summary>
                <form method="POST" action="{{ route('admin.parking.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                    @csrf
                    @include('admin.parking._fields', ['zone' => null, 'statuses' => $statuses])
                    <div class="sm:col-span-2">
                        <button type="submit"
                                class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-bold text-white hover:bg-teal-700">
                            Simpan zona
                        </button>
                    </div>
                </form>
            </details>

            {{-- Tabel zona --}}
            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Zona</th>
                            <th class="px-4 py-3">Kapasitas</th>
                            <th class="px-4 py-3">Terisi</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Buka/Tutup</th>
                            <th class="px-4 py-3">Diperbarui</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($zones as $zone)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-800">{{ $zone->name }}</p>
                                    @if ($zone->description)
                                        <p class="text-xs text-slate-500">{{ $zone->description }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $zone->capacity }}</td>
                                <td class="px-4 py-3">{{ $zone->occupied }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $badge[$zone->status_condition] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ ucfirst($zone->status_condition) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('admin.parking.toggle', $zone) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-full px-3 py-1 text-xs font-bold {{ $zone->is_open ? 'bg-teal-100 text-teal-800 hover:bg-teal-200' : 'bg-slate-800 text-white hover:bg-slate-700' }}">
                                            {{ $zone->is_open ? 'Buka' : 'Tutup' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-500">
                                    {{ $zone->updated_at->format('d M Y H:i') }}
                                    @if ($zone->updater)
                                        <br>oleh {{ $zone->updater->name }}
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.parking.edit', $zone) }}"
                                           class="rounded-lg bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700 hover:bg-slate-200">Ubah</a>
                                        <form method="POST" action="{{ route('admin.parking.destroy', $zone) }}"
                                              onsubmit="return confirm('Hapus zona ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg bg-rose-100 px-3 py-1 text-xs font-bold text-rose-700 hover:bg-rose-200">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada zona parkir.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>