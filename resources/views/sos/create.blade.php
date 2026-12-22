<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">PBI-06 · Pelaporan & Darurat</p>
            <h2 class="text-xl font-bold text-slate-800">SOS Darurat</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($activeAlert)
                @php $meta = $activeAlert->statusMeta(); @endphp
                <section class="rounded-2xl border-2 border-rose-300 bg-rose-50 p-6 shadow-sm space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="inline-block h-2.5 w-2.5 animate-pulse rounded-full {{ $meta['dot'] }}"></span>
                                <span class="rounded-full px-3 py-0.5 text-xs font-bold ring-1 ring-inset {{ $meta['badge'] }}">
                                    {{ $meta['label'] }}
                                </span>
                            </div>
                            <h3 class="mt-2 text-lg font-bold text-rose-900">Sinyal SOS Aktif — #{{ $activeAlert->id }}</h3>
                            <p class="mt-1 text-sm text-rose-800">Lokasi: <span class="font-semibold">{{ $activeAlert->lokasi }}</span></p>
                            @if ($activeAlert->pesan)
                                <p class="mt-1 text-sm text-rose-700">{{ $activeAlert->pesan }}</p>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('sos.cancel', $activeAlert) }}"
                              onsubmit="return confirm('Batalkan sinyal SOS ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="rounded-xl border border-rose-300 bg-white px-4 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100">
                                Batalkan SOS
                            </button>
                        </form>
                    </div>

                    @if ($activeAlert->status === \App\Models\SOSAlert::STATUS_DISPATCHED)
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                            <p class="font-bold">Tim sedang menuju lokasimu</p>
                            <p class="mt-1">Petugas/Tim: <span class="font-semibold">{{ $activeAlert->responder_name }}</span></p>
                            @if ($activeAlert->dispatch_note)
                                <p class="mt-1 text-xs text-amber-800">Catatan: {{ $activeAlert->dispatch_note }}</p>
                            @endif
                        </div>
                    @else
                        <p class="text-xs text-rose-700">
                            Sinyal dikirim {{ $activeAlert->created_at->locale('id')->diffForHumans() }}. Menunggu penugasan tim oleh admin.
                        </p>
                    @endif
                </section>
            @else
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-base font-bold text-slate-800">Kirim Sinyal Darurat</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Gunakan fitur ini saat membutuhkan bantuan segera akibat banjir atau keadaan darurat di lingkungan kampus.
                    </p>

                    <form method="POST" action="{{ route('sos.store') }}" class="mt-5 space-y-4">
                        @csrf

                        <div>
                            <label for="lokasi" class="block text-sm font-semibold text-slate-700">Lokasi Kejadian *</label>
                            <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi') }}" required maxlength="150"
                                   placeholder="Contoh: Gedung GKU Lantai 1 / Gerbang Selatan"
                                   class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            @error('lokasi')
                                <p role="alert" class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="block text-sm font-semibold text-slate-700">Koordinat GPS (opsional)</span>
                                <button type="button" id="btnAmbilLokasi"
                                        class="rounded-lg bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-200">
                                    Ambil Lokasi Saat Ini
                                </button>
                            </div>
                            <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <input id="latitude" name="latitude" type="text" value="{{ old('latitude') }}"
                                       placeholder="Latitude (contoh: -6.9733)"
                                       class="block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring-rose-500">
                                <input id="longitude" name="longitude" type="text" value="{{ old('longitude') }}"
                                       placeholder="Longitude (contoh: 107.6305)"
                                       class="block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-rose-500 focus:ring-rose-500">
                            </div>
                            <p id="gpsStatus" class="mt-1 text-xs text-slate-500"></p>
                            @error('latitude')
                                <p role="alert" class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                            @error('longitude')
                                <p role="alert" class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pesan" class="block text-sm font-semibold text-slate-700">Detail Situasi (opsional)</label>
                            <textarea id="pesan" name="pesan" rows="3" maxlength="1000"
                                      placeholder="Jelaskan kondisi sekitar, jumlah orang yang butuh bantuan, atau ketinggian air..."
                                      class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-rose-500 focus:ring-rose-500">{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <p role="alert" class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    class="w-full rounded-xl bg-rose-600 px-6 py-3 text-sm font-extrabold uppercase tracking-wide text-white shadow-sm hover:bg-rose-700 sm:w-auto">
                                Kirim Sinyal SOS
                            </button>
                        </div>
                    </form>
                </section>
            @endif

            {{-- Riwayat SOS pengguna --}}
            <section class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-base font-bold text-slate-800">Riwayat SOS Kamu</h3>
                </div>
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Lokasi</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Tim</th>
                            <th class="px-4 py-3">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($history as $item)
                            @php $meta = $item->statusMeta(); @endphp
                            <tr>
                                <td class="px-6 py-3">
                                    <p class="font-semibold text-slate-800">{{ $item->lokasi }}</p>
                                    @if ($item->pesan)
                                        <p class="text-xs text-slate-500">{{ $item->pesan }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-bold ring-1 ring-inset {{ $meta['badge'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}"></span>
                                        {{ $meta['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->responder_name ?? '—' }}</td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $item->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada riwayat sinyal SOS.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

        </div>
    </div>

    <script>
        document.getElementById('btnAmbilLokasi')?.addEventListener('click', () => {
            const status = document.getElementById('gpsStatus');
            if (!navigator.geolocation) {
                status.textContent = 'Browser tidak mendukung GPS. Isi koordinat secara manual jika perlu.';
                return;
            }
            status.textContent = 'Mengambil koordinat GPS...';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    document.getElementById('latitude').value = pos.coords.latitude.toFixed(7);
                    document.getElementById('longitude').value = pos.coords.longitude.toFixed(7);
                    status.textContent = 'Koordinat berhasil diambil.';
                },
                () => {
                    status.textContent = 'Gagal mengakses GPS. Pastikan izin lokasi aktif atau isi deskripsi lokasi dengan jelas.';
                }
            );
        });
    </script>
</x-app-layout>
