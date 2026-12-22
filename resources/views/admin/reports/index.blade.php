<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Operasi</p>
                <h2 class="text-xl font-bold text-slate-800">Manajemen Laporan Banjir</h2>
            </div>
            <a href="{{ route('admin.reports.export') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50">
                <i data-lucide="download" class="h-4 w-4"></i> Ekspor CSV
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <i data-lucide="check-circle-2" class="h-5 w-5 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <i data-lucide="alert-triangle" class="h-5 w-5 shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Kartu statistik --}}
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Total Laporan</span>
                        <span class="rounded-xl bg-slate-100 p-2 text-slate-600"><i data-lucide="file-text" class="h-4 w-4"></i></span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-slate-800">{{ $stats['all'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Menunggu (Pending)</span>
                        <span class="rounded-xl bg-amber-50 p-2 text-amber-600"><i data-lucide="clock" class="h-4 w-4"></i></span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-slate-800">{{ $stats['pending'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Diproses</span>
                        <span class="rounded-xl bg-indigo-50 p-2 text-indigo-600"><i data-lucide="siren" class="h-4 w-4"></i></span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-slate-800">{{ $stats['verified'] + $stats['handling'] }}</p>
                    <p class="text-xs text-slate-400">Terverifikasi + Ditangani</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Selesai</span>
                        <span class="rounded-xl bg-emerald-50 p-2 text-emerald-600"><i data-lucide="check-check" class="h-4 w-4"></i></span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-slate-800">{{ $stats['resolved'] }}</p>
                </div>
            </div>

            {{-- Filter + pencarian --}}
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-4 border-b border-slate-100 p-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap gap-2">
                        @php
                            $tabs = ['all' => 'Semua'] + collect(\App\Models\Report::STATUSES)->map(fn ($s) => $s['label'])->all();
                        @endphp
                        @foreach ($tabs as $key => $label)
                            <a href="{{ route('admin.reports.index', array_filter(['status' => $key === 'all' ? null : $key, 'q' => $search ?: null])) }}"
                               class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ $status === $key ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                {{ $label }}
                                <span class="rounded-full px-1.5 text-xs {{ $status === $key ? 'bg-white/20' : 'bg-white text-slate-500' }}">{{ $stats[$key] ?? 0 }}</span>
                            </a>
                        @endforeach
                    </div>

                    <form method="GET" action="{{ route('admin.reports.index') }}" class="flex w-full gap-2 lg:w-auto">
                        @if ($status !== 'all')
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif
                        <div class="relative flex-1 lg:w-72">
                            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                            <input type="text" name="q" value="{{ $search }}" placeholder="Cari pelapor, lokasi, isi laporan…"
                                   class="w-full rounded-xl border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-sm focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <button class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">Cari</button>
                    </form>
                </div>

                {{-- Tabel (desktop) --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Laporan</th>
                                <th class="px-5 py-3">Pelapor</th>
                                <th class="px-5 py-3">Tinggi Air</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3">Waktu</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($reports as $report)
                                @php($meta = $report->statusMeta())
                                @php($water = $report->waterLevel())
                                <tr class="hover:bg-slate-50/70">
                                    <td class="max-w-xs px-5 py-4">
                                        <p class="font-semibold text-slate-800">{{ $report->lokasi ?: 'Lokasi tidak diisi' }}</p>
                                        <p class="line-clamp-1 text-slate-500">{{ $report->pengaduan }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-slate-700">{{ $report->nama ?: ($report->user->name ?? '—') }}</p>
                                        <p class="text-xs text-slate-400">{{ $report->nim ?: '—' }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="w-28">
                                            <div class="flex justify-between text-xs">
                                                <span class="font-semibold text-slate-700">{{ $report->water_depth_cm ?? 0 }} cm</span>
                                                <span class="{{ $water['text'] }}">{{ $water['label'] }}</span>
                                            </div>
                                            <div class="mt-1 h-1.5 overflow-hidden rounded-full bg-slate-100">
                                                <div class="h-full rounded-full {{ $water['bar'] }}" style="width: {{ $water['percent'] }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $meta['badge'] }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}"></span>{{ $meta['label'] }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-500">{{ $report->created_at?->format('d M Y, H:i') }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.reports.show', $report) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-700">
                                                <i data-lucide="eye" class="h-3.5 w-3.5"></i> Detail
                                            </a>
                                            <form method="POST" action="{{ route('admin.reports.destroy', $report) }}" onsubmit="return confirm('Hapus laporan #{{ $report->id }}?')">
                                                @csrf @method('DELETE')
                                                <button class="inline-flex items-center rounded-xl bg-rose-50 px-2.5 py-1.5 text-rose-600 hover:bg-rose-100" title="Hapus">
                                                    <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-14 text-center">
                                        <i data-lucide="inbox" class="mx-auto h-8 w-8 text-slate-300"></i>
                                        <p class="mt-2 font-medium text-slate-600">Belum ada laporan yang cocok</p>
                                        <p class="text-sm text-slate-400">Ubah filter atau kata kunci pencarian.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Kartu (mobile) --}}
                <div class="divide-y divide-slate-100 md:hidden">
                    @forelse ($reports as $report)
                        @php($meta = $report->statusMeta())
                        <a href="{{ route('admin.reports.show', $report) }}" class="block space-y-2 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <p class="font-semibold text-slate-800">{{ $report->lokasi ?: 'Lokasi tidak diisi' }}</p>
                                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $meta['badge'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}"></span>{{ $meta['label'] }}
                                </span>
                            </div>
                            <p class="line-clamp-2 text-sm text-slate-500">{{ $report->pengaduan }}</p>
                            <p class="text-xs text-slate-400">{{ $report->nama ?: '—' }} · {{ $report->water_depth_cm ?? 0 }} cm · {{ $report->created_at?->diffForHumans() }}</p>
                        </a>
                    @empty
                        <p class="p-8 text-center text-sm text-slate-500">Belum ada laporan yang cocok.</p>
                    @endforelse
                </div>

                @if ($reports->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4">{{ $reports->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>