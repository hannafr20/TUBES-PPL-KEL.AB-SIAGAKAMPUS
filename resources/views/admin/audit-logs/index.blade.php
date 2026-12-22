<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">PBI-10 · Keamanan</p>
                <h2 class="text-xl font-bold text-slate-800">Audit Log Sistem</h2>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.audit.export') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i data-lucide="download" class="h-3.5 w-3.5"></i> Ekspor CSV
                </a>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white">
                    <i data-lucide="lock" class="h-3.5 w-3.5"></i> Read-Only Audit Trail
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Ringkasan --}}
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Total Log</span>
                        <span class="rounded-xl bg-slate-100 p-2 text-slate-600"><i data-lucide="scroll-text" class="h-4 w-4"></i></span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-slate-800">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Aktivitas Hari Ini</span>
                        <span class="rounded-xl bg-teal-50 p-2 text-teal-600"><i data-lucide="activity" class="h-4 w-4"></i></span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-slate-800">{{ number_format($stats['today']) }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Aktor Unik</span>
                        <span class="rounded-xl bg-violet-50 p-2 text-violet-600"><i data-lucide="users" class="h-4 w-4"></i></span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-slate-800">{{ number_format($stats['actors']) }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">IP Unik</span>
                        <span class="rounded-xl bg-sky-50 p-2 text-sky-600"><i data-lucide="globe" class="h-4 w-4"></i></span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-slate-800">{{ number_format($stats['ips']) }}</p>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                {{-- Filter --}}
                <form method="GET" action="{{ route('admin.audit.index') }}" class="grid gap-3 border-b border-slate-100 p-4 md:grid-cols-12">
                    <div class="relative md:col-span-5">
                        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari aksi, IP, nama, atau email…"
                               class="w-full rounded-xl border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div class="md:col-span-2">
                        <input type="date" name="date_from" value="{{ $dateFrom }}" title="Dari tanggal"
                               class="w-full rounded-xl border-slate-200 bg-slate-50 py-2 text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div class="md:col-span-2">
                        <input type="date" name="date_to" value="{{ $dateTo }}" title="Sampai tanggal"
                               class="w-full rounded-xl border-slate-200 bg-slate-50 py-2 text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div class="flex gap-2 md:col-span-3">
                        <button class="flex-1 rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">Terapkan</button>
                        <a href="{{ route('admin.audit.index') }}" class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-200">Reset</a>
                    </div>
                    @if ($errors->any())
                        <p class="text-xs text-rose-600 md:col-span-12">{{ $errors->first() }}</p>
                    @endif
                </form>

                <div class="flex items-center justify-between px-5 py-3 text-xs text-slate-500">
                    <span>Menampilkan {{ $logs->count() }} dari {{ number_format($logs->total()) }} log</span>
                    <span class="hidden sm:inline">Urutan: terbaru lebih dulu</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Waktu</th>
                                <th class="px-5 py-3">Pengguna</th>
                                <th class="px-5 py-3">Aksi</th>
                                <th class="px-5 py-3">IP Address</th>
                                <th class="px-5 py-3">Perangkat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($logs as $log)
                                @php($cat = $log->category())
                                <tr class="align-top hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-5 py-4 font-mono text-xs text-slate-600">
                                        {{ $log->created_at?->format('d M Y') }}<br>
                                        <span class="text-slate-400">{{ $log->created_at?->format('H:i:s') }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($log->user)
                                            <p class="font-semibold text-slate-700">{{ $log->user->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $log->user->email }}</p>
                                        @else
                                            <p class="text-slate-400">Sistem / tamu</p>
                                        @endif
                                    </td>
                                    <td class="max-w-md px-5 py-4">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $cat['badge'] }}">{{ $cat['label'] }}</span>
                                        <span class="ml-1 font-mono text-xs text-slate-500">{{ $log->action }}</span>
                                        @if ($log->description)
                                            <p class="mt-1 text-slate-600">{{ $log->description }}</p>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 font-mono text-xs text-slate-600">{{ $log->ip_address ?: '—' }}</td>
                                    <td class="px-5 py-4">
                                        @if ($log->user_agent)
                                            <details class="group text-xs">
                                                <summary class="cursor-pointer list-none font-semibold text-teal-600 hover:underline">Lihat detail</summary>
                                                <p class="mt-1 max-w-xs break-words font-mono text-[11px] text-slate-500">{{ $log->user_agent }}</p>
                                            </details>
                                        @else
                                            <span class="text-slate-300">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-14 text-center">
                                        <i data-lucide="inbox" class="mx-auto h-8 w-8 text-slate-300"></i>
                                        <p class="mt-2 font-medium text-slate-600">Belum ada log yang cocok</p>
                                        <p class="text-sm text-slate-400">Ubah kata kunci atau rentang tanggal.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($logs->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4">{{ $logs->links() }}</div>
                @endif
            </div>

            <p class="flex items-center gap-2 text-xs text-slate-400">
                <i data-lucide="shield-check" class="h-4 w-4"></i>
                Log audit tidak dapat diubah atau dihapus dari antarmuka ini.
            </p>
        </div>
    </div>
</x-app-layout>