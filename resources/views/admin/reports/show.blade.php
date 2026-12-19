<x-app-layout>
    @php
        $meta  = $report->statusMeta();
        $water = $report->waterLevel();
        $photo = $report->photoUrl();
        $hasCoord = filled($report->latitude) && filled($report->longitude);
        $currentStatus = old('status', $report->status);
    @endphp

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-600 hover:underline">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Kembali ke daftar
                </a>
                <h2 class="mt-1 text-xl font-bold text-slate-800">Laporan #{{ $report->id }}</h2>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-sm font-semibold ring-1 ring-inset {{ $meta['badge'] }}">
                <span class="h-2 w-2 rounded-full {{ $meta['dot'] }}"></span>{{ $meta['label'] }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <i data-lucide="check-circle-2" class="h-5 w-5 shrink-0"></i><span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                {{-- KIRI: detail --}}
                <div class="space-y-6 lg:col-span-2">
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        @if ($photo)
                            <a href="{{ $photo }}" target="_blank" rel="noopener">
                                <img src="{{ $photo }}" alt="Foto bukti laporan #{{ $report->id }}" class="h-72 w-full object-cover sm:h-96">
                            </a>
                        @else
                            <div class="flex h-56 flex-col items-center justify-center bg-slate-50 text-slate-400">
                                <i data-lucide="image-off" class="h-9 w-9"></i>
                                <p class="mt-2 text-sm">Foto bukti tidak tersedia</p>
                                <p class="text-xs">Jalankan <code class="rounded bg-slate-200 px-1">php artisan storage:link</code> bila foto seharusnya ada.</p>
                            </div>
                        @endif

                        <div class="space-y-5 p-6">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Lokasi kejadian</p>
                                <h3 class="text-lg font-bold text-slate-800">{{ $report->lokasi ?: 'Tidak diisi' }}</h3>
                                @if ($report->location_type)
                                    <span class="mt-1 inline-block rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium capitalize text-slate-600">Zona: {{ $report->location_type }}</span>
                                @endif
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Deskripsi laporan</p>
                                <p class="mt-1 whitespace-pre-line text-slate-700">{{ $report->pengaduan ?: '—' }}</p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <div class="flex items-end justify-between">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ketinggian air</p>
                                        <p class="text-2xl font-bold text-slate-800">{{ $report->water_depth_cm ?? 0 }} <span class="text-base font-medium text-slate-500">cm</span></p>
                                    </div>
                                    <span class="text-sm font-semibold {{ $water['text'] }}">{{ $water['label'] }}</span>
                                </div>
                                <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-slate-200">
                                    <div class="h-full rounded-full {{ $water['bar'] }}" style="width: {{ $water['percent'] }}%"></div>
                                </div>
                                <div class="mt-1 flex justify-between text-[11px] text-slate-400"><span>0</span><span>30</span><span>60</span><span>100+ cm</span></div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400"><i data-lucide="map-pin" class="h-3.5 w-3.5"></i> Koordinat</p>
                                    @if ($hasCoord)
                                        <p class="mt-1 font-mono text-sm text-slate-700">{{ $report->latitude }}, {{ $report->longitude }}</p>
                                        <a href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}" target="_blank" rel="noopener" class="mt-1 inline-block text-xs font-semibold text-teal-600 hover:underline">Buka di Google Maps ↗</a>
                                    @else
                                        <p class="mt-1 text-sm text-slate-400">Tidak ada koordinat</p>
                                    @endif
                                </div>
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400"><i data-lucide="user" class="h-3.5 w-3.5"></i> Pelapor</p>
                                    <p class="mt-1 font-semibold text-slate-700">{{ $report->nama ?: ($report->user->name ?? '—') }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $report->nim ?: 'NIM -' }} · {{ $report->jurusan ?: 'Jurusan -' }}
                                    </p>
                                    @if ($report->user?->email)
                                        <p class="text-xs text-slate-400">{{ $report->user->email }}</p>
                                    @endif
                                </div>
                            </div>

                            @if ($report->status === 'rejected' && filled($report->rejection_reason))
                                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4">
                                    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-rose-600"><i data-lucide="octagon-x" class="h-3.5 w-3.5"></i> Alasan penolakan</p>
                                    <p class="mt-1 text-sm text-rose-800">{{ $report->rejection_reason }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- KANAN: aksi --}}
                <div class="space-y-6">
                    <form method="POST" action="{{ route('admin.reports.status', $report) }}"
                          x-data="{ status: '{{ $currentStatus }}' }"
                          class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        @csrf @method('PATCH')
                        <h3 class="font-bold text-slate-800">Perbarui Status</h3>

                        <div class="space-y-2">
                            @foreach (\App\Models\Report::STATUSES as $key => $s)
                                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm hover:bg-slate-50 has-[:checked]:border-teal-500 has-[:checked]:bg-teal-50">
                                    <input type="radio" name="status" value="{{ $key }}" x-model="status" class="text-teal-600 focus:ring-teal-500" @checked($currentStatus === $key)>
                                    <span class="h-2 w-2 rounded-full {{ $s['dot'] }}"></span>
                                    <span class="font-medium text-slate-700">{{ $s['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('status') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

                        <div x-show="status === 'rejected'" x-cloak>
                            <label for="rejection_reason" class="text-sm font-medium text-slate-700">Alasan penolakan <span class="text-rose-500">*</span></label>
                            <textarea id="rejection_reason" name="rejection_reason" rows="3" maxlength="500"
                                      class="mt-1 w-full rounded-xl border-slate-200 text-sm focus:border-rose-500 focus:ring-rose-500"
                                      placeholder="Mis. foto tidak jelas / lokasi tidak sesuai">{{ old('rejection_reason', $report->rejection_reason) }}</textarea>
                            @error('rejection_reason') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <button class="w-full rounded-xl bg-teal-600 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Simpan Status</button>
                    </form>

                    <div class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5 text-sm shadow-sm">
                        <h3 class="font-bold text-slate-800">Riwayat</h3>
                        <div class="flex justify-between"><span class="text-slate-500">Dilaporkan</span><span class="font-medium text-slate-700">{{ $report->created_at?->format('d M Y, H:i') }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Diperbarui</span><span class="font-medium text-slate-700">{{ $report->updated_at?->format('d M Y, H:i') }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Ditinjau oleh</span><span class="font-medium text-slate-700">{{ $report->reviewer->name ?? '—' }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Waktu tinjau</span><span class="font-medium text-slate-700">{{ $report->reviewed_at?->format('d M Y, H:i') ?? '—' }}</span></div>
                    </div>

                    <form method="POST" action="{{ route('admin.reports.destroy', $report) }}" onsubmit="return confirm('Hapus laporan #{{ $report->id }}?')">
                        @csrf @method('DELETE')
                        <button class="flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-100">
                            <i data-lucide="trash-2" class="h-4 w-4"></i> Hapus Laporan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>[x-cloak]{display:none !important}</style>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>try { lucide.createIcons(); } catch (e) {}</script>
</x-app-layout>