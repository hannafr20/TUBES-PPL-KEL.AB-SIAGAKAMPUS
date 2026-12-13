<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">PBI-09 · Peta & Informasi</p>
            <h2 class="text-xl font-bold text-slate-800">Parkir Aman</h2>
        </div>
    </x-slot>

    @php
        $badge = [
            'aman' => ['Aman', 'bg-emerald-100 text-emerald-800'],
            'siaga' => ['Siaga', 'bg-amber-100 text-amber-800'],
            'tergenang' => ['Tergenang', 'bg-rose-100 text-rose-800'],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <section class="rounded-2xl bg-slate-900 p-5 text-white">
                <p class="text-sm text-slate-300">Slot kosong di zona yang aman dan terbuka</p>
                <p class="mt-1 text-4xl font-extrabold">{{ $totalAvailable }}</p>
                <p class="mt-2 text-xs text-slate-400">
                    Data diperbarui oleh admin. Tetap periksa kondisi lapangan sebelum memindahkan kendaraan.
                </p>
            </section>

            @forelse ($zones as $zone)
                @php
                    [$label, $class] = $badge[$zone->status_condition] ?? ['-', 'bg-slate-100 text-slate-700'];
                    $unsafe = ! $zone->is_open || $zone->status_condition === 'tergenang';
                    $percent = $zone->capacity > 0 ? min(100, round($zone->occupied / $zone->capacity * 100)) : 0;
                @endphp

                <article class="rounded-2xl border p-5 shadow-sm {{ $unsafe ? 'border-rose-200 bg-rose-50' : 'border-slate-200 bg-white' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">{{ $zone->name }}</h3>
                            @if ($zone->description)
                                <p class="text-sm text-slate-500">{{ $zone->description }}</p>
                            @endif
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $class }}">{{ $label }}</span>
                            @unless ($zone->is_open)
                                <span class="rounded-full bg-slate-800 px-3 py-1 text-xs font-bold text-white">Ditutup</span>
                            @endunless
                        </div>
                    </div>

                    <div class="mt-4 h-2 w-full rounded-full bg-slate-200">
                        <div class="h-2 rounded-full {{ $unsafe ? 'bg-rose-500' : 'bg-teal-500' }}"
                             style="width: {{ $percent }}%"></div>
                    </div>

                    <div class="mt-2 flex items-center justify-between text-sm">
                        <span class="font-semibold text-slate-700">{{ $zone->available }} kosong dari {{ $zone->capacity }} slot</span>
                        <span class="text-xs text-slate-400">Diperbarui {{ $zone->updated_at->format('d M Y H:i') }}</span>
                    </div>
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                    Belum ada data zona parkir.
                </p>
            @endforelse

        </div>
    </div>
</x-app-layout>