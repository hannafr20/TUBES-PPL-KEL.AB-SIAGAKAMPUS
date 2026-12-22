<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Peta & Informasi</p>
            <h2 class="text-xl font-bold text-slate-800">{{ __('Prakiraan Cuaca') }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Pencarian Kota --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="GET" action="{{ route('cuaca.index') }}" class="flex flex-col gap-2 sm:flex-row">
                    <div class="relative flex-1 min-w-0">
                        <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                        <input name="kota" value="{{ $kota }}" aria-label="Nama kota" placeholder="Cari nama kota (mis. Bandung, Jakarta)..."
                               required minlength="2" maxlength="100"
                               class="block w-full rounded-xl border-slate-300 pl-10 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-teal-700">
                        Cari
                    </button>
                </form>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-medium text-slate-400">Cepat:</span>
                    <a href="{{ route('cuaca.index', ['kota' => 'Dayeuhkolot']) }}"
                       class="rounded-full border border-teal-200 bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700 transition hover:bg-teal-100">
                        Telkom University (Dayeuhkolot)
                    </a>
                    @foreach ($riwayat as $r)
                        <span class="inline-flex items-center overflow-hidden rounded-full border border-slate-200 bg-slate-50">
                            <a href="{{ route('cuaca.index', ['kota' => $r->kota]) }}"
                               class="px-3 py-1 text-xs font-semibold text-slate-700 transition hover:bg-teal-50 hover:text-teal-700">
                                {{ $r->kota }}
                            </a>
                            <form method="POST" action="{{ route('cuaca.destroy', $r) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus {{ $r->kota }}" aria-label="Hapus {{ $r->kota }}"
                                        class="border-l border-slate-200 px-2 py-1 text-xs text-slate-400 hover:bg-rose-50 hover:text-rose-600">
                                    ×
                                </button>
                            </form>
                        </span>
                    @endforeach
                </div>

                @if (session('status'))
                    <p role="status" class="mt-3 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-sm text-emerald-700">{{ session('status') }}</p>
                @endif

                @error('kota')
                    <p role="alert" class="mt-3 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-sm text-rose-700">{{ $message }}</p>
                @enderror
                @if ($error)
                    <p role="alert" class="mt-3 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-sm text-rose-700">{{ $error }}</p>
                @endif
            </section>

            @if ($cuaca)
                @php
                    $now = $cuaca['current'];
                    $d = $cuaca['daily'];
                    [$ikon, $teks] = \App\Models\Cuaca::keterangan($now['weather_code'] ?? null);
                    $terendah = min($d['temperature_2m_min']);
                    $lebar = max(max($d['temperature_2m_max']) - $terendah, 1);
                @endphp

                {{-- Cuaca Saat Ini --}}
                <section class="rounded-2xl bg-gradient-to-br from-sky-700 to-teal-700 p-6 text-white shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="flex items-center gap-1.5 text-sm font-medium text-sky-100">
                                <i data-lucide="map-pin" class="h-4 w-4"></i>
                                {{ $lokasi['name'] }}, {{ $lokasi['country'] ?? '' }}
                            </p>
                            <div class="mt-2 flex items-center gap-3">
                                <span class="text-5xl" aria-hidden="true">{{ $ikon }}</span>
                                <span class="text-5xl font-extrabold tracking-tight">{{ round($now['temperature_2m']) }}°C</span>
                            </div>
                            <p class="mt-2 text-sm font-medium text-sky-50">
                                {{ $teks }}, terasa {{ round($now['apparent_temperature']) }}°C
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="rounded-xl bg-white/10 px-3.5 py-2.5 backdrop-blur">
                                <p class="text-sky-100">Kelembapan</p>
                                <p class="mt-0.5 text-base font-bold">{{ $now['relative_humidity_2m'] }}%</p>
                            </div>
                            <div class="rounded-xl bg-white/10 px-3.5 py-2.5 backdrop-blur">
                                <p class="text-sky-100">Angin</p>
                                <p class="mt-0.5 text-base font-bold">{{ round($now['wind_speed_10m']) }} km/jam</p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Prakiraan 7 Hari --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-4">
                        <h3 class="text-sm font-bold text-slate-800">Prakiraan 7 Hari</h3>
                    </div>
                    <ul class="divide-y divide-slate-100 px-4 sm:px-6">
                        @foreach ($d['time'] as $i => $tgl)
                            @php
                                [$ikonHari, $teksHari] = \App\Models\Cuaca::keterangan($d['weather_code'][$i] ?? null);
                                $min = $d['temperature_2m_min'][$i] ?? $terendah;
                                $max = $d['temperature_2m_max'][$i] ?? $min;
                                $peluang = $d['precipitation_probability_max'][$i] ?? 0;
                            @endphp
                            <li class="flex items-center gap-3 py-3.5 text-sm">
                                <span class="w-20 font-medium text-slate-700">{{ \Carbon\Carbon::parse($tgl)->locale('id')->translatedFormat('D, j/n') }}</span>
                                <span class="text-lg" title="{{ $teksHari }}" role="img" aria-label="{{ $teksHari }}">{{ $ikonHari }}</span>
                                <span class="w-12 rounded-full bg-sky-50 px-2 py-0.5 text-center text-xs font-semibold text-sky-700" title="Peluang hujan">
                                    {{ $peluang }}%
                                </span>
                                <span class="w-8 text-right text-slate-400">{{ round($min) }}°</span>
                                <div class="relative h-2 flex-1 rounded-full bg-slate-100">
                                    <div class="absolute inset-y-0 rounded-full bg-gradient-to-r from-sky-400 to-amber-400"
                                         style="left: {{ ($min - $terendah) / $lebar * 100 }}%; width: {{ max(($max - $min) / $lebar * 100, 4) }}%"></div>
                                </div>
                                <span class="w-8 font-bold text-slate-700">{{ round($max) }}°</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @elseif (! $error)
                <section class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
                    <i data-lucide="cloud-sun" class="mx-auto h-10 w-10 text-teal-500"></i>
                    <p class="mt-3 text-sm font-semibold text-slate-700">Cari nama kota untuk melihat prakiraan cuaca</p>
                    <p class="mt-1 text-xs text-slate-500">Contoh: Bandung, Dayeuhkolot, Jakarta, atau Surabaya.</p>
                </section>
            @endif

            <p class="px-1 text-xs text-slate-400">
                <a href="https://open-meteo.com/" target="_blank" rel="noopener noreferrer" class="underline hover:text-slate-600">
                    Weather data by Open-Meteo.com
                </a>
            </p>
        </div>
    </div>
</x-app-layout>
