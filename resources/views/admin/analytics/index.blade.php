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

            {{-- GRAFIK TREN DAN STATUS: ditambahkan di commit berikutnya (tempel di bawah baris ini) --}}

        </div>
    </div>
</x-app-layout>