<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Pengelolaan</p>
                <h2 class="text-xl font-bold text-slate-800">Dispatch Sinyal SOS</h2>
            </div>
            <a href="{{ route('admin.sos.export') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50">
                <i data-lucide="download" class="h-4 w-4"></i> Ekspor CSV
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
                    <p class="text-xs text-rose-700">SOS aktif</p>
                    <p class="mt-1 text-2xl font-bold text-rose-800">{{ $stats['active'] }}</p>
                </div>
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
                    <p class="text-xs text-amber-700">Sedang ditugaskan</p>
                    <p class="mt-1 text-2xl font-bold text-amber-800">{{ $stats['dispatched'] }}</p>
                </div>
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
                    <p class="text-xs text-emerald-700">Selesai</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-800">{{ $stats['resolved'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs text-slate-500">Total sinyal</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">{{ $stats['all'] }}</p>
                </div>
            </div>

            {{-- Filter & Pencarian --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm space-y-4">
                <div class="flex flex-wrap gap-2">
                    @php
                        $tabs = [
                            'all' => 'Semua ('.$stats['all'].')',
                            'active' => 'Aktif ('.$stats['active'].')',
                            'dispatched' => 'Ditugaskan ('.$stats['dispatched'].')',
                            'resolved' => 'Selesai ('.$stats['resolved'].')',
                            'cancelled' => 'Dibatalkan ('.$stats['cancelled'].')',
                        ];
                    @endphp
                    @foreach ($tabs as $key => $label)
                        <a href="{{ route('admin.sos.index', array_filter(['status' => $key, 'q' => $search])) }}"
                           class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $status === $key ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('admin.sos.index') }}" class="flex flex-wrap gap-2">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama pelapor, lokasi, pesan, atau tim..."
                           class="min-w-0 flex-1 rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    <button type="submit"
                            class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-bold text-white hover:bg-teal-700">
                        Cari
                    </button>
                    @if ($search !== '' || $status !== 'all')
                        <a href="{{ route('admin.sos.index') }}"
                           class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-200">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            {{-- Tabel Antrian SOS --}}
            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Pelapor</th>
                            <th class="px-4 py-3">Lokasi & Situasi</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Tim / Petugas</th>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($alerts as $alert)
                            @php $meta = $alert->statusMeta(); @endphp
                            <tr class="{{ $alert->status === 'active' ? 'bg-rose-50/40' : '' }}">
                                <td class="px-4 py-3 align-top">
                                    <p class="font-semibold text-slate-800">{{ $alert->user?->name ?? 'Pengguna' }}</p>
                                    <p class="text-xs text-slate-500">{{ $alert->user?->phone ?? $alert->user?->email ?? '—' }}</p>
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <p class="font-semibold text-slate-800">{{ $alert->lokasi }}</p>
                                    @if ($alert->pesan)
                                        <p class="mt-0.5 max-w-sm text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($alert->pesan, 90) }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-bold ring-1 ring-inset {{ $meta['badge'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}"></span>
                                        {{ $meta['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 align-top text-slate-700">
                                    {{ $alert->responder_name ?? '—' }}
                                </td>
                                <td class="px-4 py-3 align-top text-xs text-slate-500">
                                    {{ $alert->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-4 py-3 align-top text-right">
                                    <a href="{{ route('admin.sos.show', $alert) }}"
                                       class="inline-flex items-center rounded-xl bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-700">
                                        Tangani
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada sinyal SOS yang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($alerts->hasPages())
                    <div class="border-t border-slate-200 px-6 py-4">
                        {{ $alerts->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
