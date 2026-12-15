<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">PBI-14 · Pengelolaan</p>
                <h2 class="text-xl font-bold text-slate-800">Dashboard Analitik</h2>
                <p class="text-sm text-slate-500">Statistik dan tren penanganan banjir.</p>
            </div>

            <div class="inline-flex rounded-xl border border-slate-200 bg-white p-1 text-sm shadow-sm">
                @foreach ($periods as $period)
                    <a href="{{ route('admin.analytics.index', ['period' => $period]) }}"
                       class="rounded-lg px-3 py-1.5 font-semibold {{ $days === $period ? 'bg-teal-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        {{ $period }} hari
                    </a>
                @endforeach
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if ($summary['total'] === 0)
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center text-sm text-slate-500">
                    Belum ada laporan pada {{ $days }} hari terakhir, jadi grafik masih kosong.
                </div>
            @endif

            {{-- Kartu ringkasan --}}
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Total laporan</p>
                    <p class="mt-1 text-3xl font-bold text-slate-800">{{ $summary['total'] }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $days }} hari terakhir</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Laporan selesai</p>
                    <p class="mt-1 text-3xl font-bold text-emerald-600">{{ $summary['resolved_rate'] }}%</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $summary['by_status']['resolved'] }} dari {{ $summary['total'] }} laporan</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Laporan ditolak</p>
                    <p class="mt-1 text-3xl font-bold text-rose-600">{{ $summary['rejected_rate'] }}%</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $summary['by_status']['rejected'] }} dari {{ $summary['total'] }} laporan</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Rata-rata waktu respons</p>
                    <p class="mt-1 text-3xl font-bold text-teal-600">
                        @if ($summary['avg_response_hours'] === null)
                            -
                        @else
                            {{ $summary['avg_response_hours'] }} <span class="text-base font-semibold">jam</span>
                        @endif
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Dari laporan masuk sampai ditinjau admin</p>
                </div>
            </div>

            {{-- Tren harian + distribusi status --}}
            @php
                $maxTrend = max(1, collect($trend)->max('count'));
                $statusBar = [
                    'pending' => 'bg-amber-500',
                    'verified' => 'bg-sky-500',
                    'handling' => 'bg-indigo-500',
                    'resolved' => 'bg-emerald-500',
                    'rejected' => 'bg-rose-500',
                ];
            @endphp

            <div class="grid gap-6 lg:grid-cols-3">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
                    <div class="flex items-baseline justify-between">
                        <h3 class="font-bold text-slate-800">Tren laporan per hari</h3>
                        <span class="text-xs text-slate-400">Puncak: {{ $maxTrend }} laporan/hari</span>
                    </div>

                    <div class="mt-4 flex h-48 items-end gap-px">
                        @foreach ($trend as $day)
                            <div class="group flex h-full flex-1 items-end" title="{{ $day['label'] }}: {{ $day['count'] }} laporan">
                                <div class="w-full rounded-t bg-teal-500 group-hover:bg-teal-700"
                                     style="height: {{ $day['count'] > 0 ? max(4, round($day['count'] / $maxTrend * 100)) : 0 }}%"></div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-2 flex justify-between text-xs text-slate-400">
                        <span>{{ $trend[0]['label'] }}</span>
                        <span>{{ $trend[count($trend) - 1]['label'] }}</span>
                    </div>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="font-bold text-slate-800">Status laporan</h3>

                    <div class="mt-4 space-y-4">
                        @foreach ($statuses as $status)
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium text-slate-700">{{ $status['label'] }}</span>
                                    <span class="text-slate-500">{{ $status['count'] }} · {{ $status['percent'] }}%</span>
                                </div>
                                <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                                    <div class="h-2 rounded-full {{ $statusBar[$status['key']] ?? 'bg-slate-400' }}"
                                         style="width: {{ $status['percent'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- BAGIAN LANJUTAN: tinggi air, lokasi teratas, parkir (tempel di bawah baris ini) --}}

        </div>
    </div>
</x-app-layout>