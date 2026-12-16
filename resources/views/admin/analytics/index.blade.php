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

            {{-- Tinggi air + lokasi teratas + parkir --}}
            @php
                $waterBar = [
                    'Rendah' => 'bg-emerald-500',
                    'Sedang' => 'bg-amber-400',
                    'Tinggi' => 'bg-orange-500',
                    'Bahaya' => 'bg-rose-500',
                ];
            @endphp

            <div class="grid gap-6 lg:grid-cols-3">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="font-bold text-slate-800">Tingkat ketinggian air</h3>
                    <div class="mt-4 space-y-4">
                        @foreach ($waterLevels as $level)
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium text-slate-700">{{ $level['label'] }}</span>
                                    <span class="text-slate-500">{{ $level['count'] }} · {{ $level['percent'] }}%</span>
                                </div>
                                <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                                    <div class="h-2 rounded-full {{ $waterBar[$level['label']] ?? 'bg-slate-400' }}"
                                         style="width: {{ $level['percent'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-4 text-xs text-slate-400">Rendah &lt;10 cm · Sedang 10-29 cm · Tinggi 30-59 cm · Bahaya ≥60 cm</p>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="font-bold text-slate-800">Lokasi paling sering dilaporkan</h3>

                    @forelse ($locations as $index => $location)
                        <div class="mt-4 flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-teal-50 text-sm font-bold text-teal-700">
                                {{ $index + 1 }}
                            </span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-slate-800">{{ $location['label'] }}</p>
                                <p class="text-xs text-slate-400">Air tertinggi {{ $location['max_depth'] }} cm</p>
                            </div>
                            <span class="text-sm font-bold text-slate-700">{{ $location['count'] }}</span>
                        </div>
                    @empty
                        <p class="mt-4 text-sm text-slate-500">Belum ada data lokasi.</p>
                    @endforelse
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-baseline justify-between">
                        <h3 class="font-bold text-slate-800">Zona parkir</h3>
                        <a href="{{ route('admin.parking.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800">Kelola</a>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-slate-800">{{ $parking['occupancy'] }}%</p>
                    <p class="text-xs text-slate-400">Okupansi: {{ $parking['occupied'] }} dari {{ $parking['capacity'] }} slot</p>
                    <div class="mt-2 h-2 w-full rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-teal-500" style="width: {{ $parking['occupancy'] }}%"></div>
                    </div>

                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Slot kosong di zona aman</dt>
                            <dd class="font-semibold text-slate-800">{{ $parking['safe_available'] }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Zona tergenang</dt>
                            <dd class="font-semibold text-rose-600">{{ $parking['flooded'] }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Zona ditutup</dt>
                            <dd class="font-semibold text-slate-800">{{ $parking['closed'] }}</dd>
                        </div>
                    </dl>
                </section>
            </div>

        </div>
    </div>
</x-app-layout>