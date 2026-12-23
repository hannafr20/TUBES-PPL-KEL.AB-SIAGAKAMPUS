<x-siaga-layout title="Penugasan Saya" breadcrumb="Penugasan Saya" active-route="assignments.mine">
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

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">PBI-08 · Tugas Penanggulangan Bencana</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Penugasan SAR saya</h1>
            <p class="mt-1.5 max-w-2xl text-[15px] leading-relaxed text-slate-500">
                Daftar tugas penanggulangan bencana yang diberikan kepada akun Anda beserta pembaruan progres lapangan.
            </p>
        </div>
        @role('admin')
            <a href="{{ route('admin.assignments.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                <i data-lucide="arrow-left" class="h-4 w-4"></i> Kelola semua penugasan
            </a>
        @endrole
    </div>

    <section class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total tugas saya</p>
            <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Tugas aktif</p>
            <p class="mt-3 text-3xl font-extrabold text-indigo-600">{{ $stats['active'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Tugas selesai</p>
            <p class="mt-3 text-3xl font-extrabold text-emerald-600">{{ $stats['completed'] }}</p>
        </div>
    </section>

    <section class="mt-6 space-y-4">
        @forelse ($assignments as $item)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($item->code)
                                <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-600">{{ $item->code }}</span>
                            @endif
                            <h2 class="text-base font-bold text-slate-900">{{ $item->title }}</h2>
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $priorityBadge[$item->priority] ?? '' }}">
                                Prioritas {{ ucfirst($item->priority) }}
                            </span>
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $statusBadge[$item->status] ?? '' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </div>
                        <p class="mt-2 flex items-center gap-1.5 text-sm text-slate-600">
                            <i data-lucide="map-pin" class="h-4 w-4 text-teal-600"></i>
                            <span>{{ $item->location_name }}</span>
                        </p>
                        @if ($item->instructions)
                            <p class="mt-2 text-sm text-slate-600">{{ $item->instructions }}</p>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('assignments.mine.status', $item) }}" class="flex shrink-0 items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 focus:border-teal-500 focus:outline-none">
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" @selected($item->status === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="rounded-xl bg-teal-600 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-700">
                            Perbarui status
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                Belum ada penugasan penanggulangan bencana untuk akun Anda saat ini.
            </div>
        @endforelse
    </section>
</x-siaga-layout>
