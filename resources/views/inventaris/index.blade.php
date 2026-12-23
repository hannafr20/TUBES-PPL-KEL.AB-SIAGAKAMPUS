<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Pengelolaan</p>
            <h2 class="text-xl font-bold text-slate-800">Inventaris Bencana</h2>
        </div>
    </x-slot>

    @php
        $isAdminOrDosen = auth()->check() && auth()->user()->hasAnyRole(['admin', 'dosen']);
        $typeBadges = [
            'gedung' => 'bg-sky-100 text-sky-800',
            'taman' => 'bg-emerald-100 text-emerald-800',
            'lapangan' => 'bg-amber-100 text-amber-800',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('inventories.index') }}">🎒 Inventaris Bencana Tel-U (PBI 12)</a>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('reports.create') }}" class="btn btn-danger btn-sm fw-semibold">🚨 Lapor Banjir (PBI 4)</a>
            <a href="{{ route('edukasi.index') }}" class="btn btn-success btn-sm fw-semibold">📚 Edukasi (PBI 13)</a>
        </div>
    </div>
</nav>

            @if (session('success'))
                <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-bold">Terjadi kesalahan:</p>
                    <ul class="mt-1 list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Tambah Inventaris (Hanya Admin & Dosen) --}}
            @if ($isAdminOrDosen)
                <details class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" @if ($errors->any()) open @endif>
                    <summary class="cursor-pointer text-sm font-bold text-teal-700">+ Tambah / Update Stok Inventaris</summary>
                    <form action="{{ route('inventories.store') }}" method="POST" class="mt-4 grid gap-4 sm:grid-cols-2">
                        @csrf
                        <div>
                            <label for="preset-lokasi" class="block text-xs font-semibold text-slate-700">Pilih Cepat Lokasi Tel-U (Opsional)</label>
                            <select id="preset-lokasi" class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                <option value="">-- Pilih atau ketik manual --</option>
                                <option value="Gedung Kuliah Terpadu TULT" data-type="gedung">Gedung Kuliah Terpadu TULT</option>
                                <option value="Gedung Grha Widyatama (GKU)" data-type="gedung">Gedung Grha Widyatama (GKU)</option>
                                <option value="Gedung Cacuk Gunawan (FRI)" data-type="gedung">Gedung Cacuk Gunawan (FRI)</option>
                                <option value="Asrama Putri Gedung C & D" data-type="gedung">Asrama Putri Gedung C & D</option>
                                <option value="Gedung Rektorat Bangkit" data-type="gedung">Gedung Rektorat Bangkit</option>
                                <option value="Danau Situ Techno" data-type="taman">Danau Situ Techno</option>
                                <option value="Taman Danau Galau & Open Library" data-type="taman">Taman Danau Galau & Open Library</option>
                                <option value="Lapangan Merah Tel-U" data-type="lapangan">Lapangan Merah Tel-U</option>
                                <option value="Lapangan Basket Student Center" data-type="lapangan">Lapangan Basket Student Center</option>
                            </select>
                        </div>

                        <div>
                            <label for="input-lokasi" class="block text-xs font-semibold text-slate-700">Nama Lokasi *</label>
                            <input type="text" id="input-lokasi" name="lokasi" required
                                   placeholder="Contoh: Gedung Bangkit / Taman GKU"
                                   class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                        </div>

                        <div>
                            <label for="input-type" class="block text-xs font-semibold text-slate-700">Tipe Lokasi *</label>
                            <select id="input-type" name="location_type" required
                                    class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                <option value="gedung">Gedung</option>
                                <option value="taman">Taman</option>
                                <option value="lapangan">Lapangan</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div class="col-span-2">
                                <label for="atribut" class="block text-xs font-semibold text-slate-700">Jenis Atribut *</label>
                                <select id="atribut" name="atribut" required
                                        class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                    @foreach ($atributList as $attr)
                                        <option value="{{ $attr }}">{{ $attr }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="jumlah" class="block text-xs font-semibold text-slate-700">Jumlah *</label>
                                <input id="jumlah" type="number" name="jumlah" min="1" value="1" required
                                       class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            </div>
                        </div>

                        <div class="sm:col-span-2 flex justify-end">
                            <button type="submit"
                                    class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-teal-700">
                                Simpan Inventaris
                            </button>
                        </div>
                    </form>
                </details>
            @endif

            {{-- Filter Tipe Lokasi --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-base font-bold text-slate-800">Daftar Lokasi Inventaris</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach (['' => 'Semua', 'gedung' => 'Gedung', 'taman' => 'Taman', 'lapangan' => 'Lapangan'] as $val => $label)
                        <a href="{{ $val ? route('inventories.index', ['location_type' => $val]) : route('inventories.index') }}"
                           class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition {{ request('location_type', '') === $val ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Daftar Lokasi & Stok --}}
            @forelse ($inventories as $inventory)
                <section x-data="{ modalOpen: false }" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" id="lokasi-{{ $inventory->id }}">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                        <div class="flex items-center gap-2.5">
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase {{ $typeBadges[$inventory->location_type] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $inventory->location_type }}
                            </span>
                            <h4 class="text-base font-bold text-slate-800">{{ $inventory->lokasi }}</h4>
                        </div>
                        @auth
                            <button type="button" @click="modalOpen = true"
                                    class="rounded-xl bg-amber-500 px-3.5 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-amber-600">
                                Isi Form Pemakaian
                            </button>
                        @endauth
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-5 py-2.5">Jenis Atribut</th>
                                    <th class="px-4 py-2.5">Stok Tersedia</th>
                                    @if ($isAdminOrDosen)
                                        <th class="px-5 py-2.5">Update Stok</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($inventory->items as $item)
                                    <tr>
                                        <td class="px-5 py-3 font-semibold text-slate-800">{{ $item->atribut }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex rounded-full px-3 py-0.5 text-xs font-bold {{ $item->jumlah > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                                {{ $item->jumlah }}
                                            </span>
                                        </td>
                                        @if ($isAdminOrDosen)
                                            <td class="px-5 py-3">
                                                <form action="{{ route('inventories.items.update', $item->id) }}" method="POST" class="flex items-center gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="0"
                                                           class="w-24 rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                                    <button type="submit" class="rounded-xl bg-slate-900 px-3 py-1.5 text-xs font-bold text-white hover:bg-slate-700">
                                                        Simpan
                                                    </button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($inventory->usages->isNotEmpty())
                        <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-4">
                            <p class="mb-2 text-xs font-bold uppercase tracking-wide text-slate-500">Riwayat Pemakaian Terbaru</p>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-slate-200 text-xs">
                                    <thead class="text-left text-slate-500">
                                        <tr>
                                            <th class="py-1.5 pr-3">Waktu</th>
                                            <th class="py-1.5 pr-3">Nama (NIM)</th>
                                            <th class="py-1.5 pr-3">Atribut & Jumlah</th>
                                            <th class="py-1.5 pr-3">Alasan</th>
                                            <th class="py-1.5">Foto</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($inventory->usages as $usage)
                                            <tr>
                                                <td class="py-2 pr-3 text-slate-500">{{ $usage->created_at->format('d/m/Y H:i') }}</td>
                                                <td class="py-2 pr-3 font-medium text-slate-700">{{ $usage->nama }} ({{ $usage->nim }})</td>
                                                <td class="py-2 pr-3">{{ $usage->item->atribut ?? '-' }} (<strong>{{ $usage->jumlah_diambil }}</strong>)</td>
                                                <td class="py-2 pr-3 text-slate-600">{{ $usage->alasan }}</td>
                                                <td class="py-2">
                                                    <a href="{{ asset('storage/'.$usage->photo_path) }}" target="_blank" rel="noopener noreferrer"
                                                       class="font-semibold text-teal-700 underline">Lihat</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

        {{-- MODAL FORM PEMAKAIAN --}}
        <div class="modal fade" id="modalPakai{{ $inventory->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('inventories.usage.store', $inventory->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title fw-bold">Form Pemakaian — {{ $inventory->lokasi }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Atribut yang Diambil *</label>
                                <select name="inventory_item_id" class="form-select" required>
                                    @foreach ($inventory->items as $item)
                                        <option value="{{ $item->id }}" {{ $item->jumlah == 0 ? 'disabled' : '' }}>
                                            {{ $item->atribut }} (Stok: {{ $item->jumlah }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Jumlah Diambil *</label>
                                <input type="number" name="jumlah_diambil" min="1" value="1" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Nama *</label>
                                <input type="text" name="nama" class="form-control" value="{{ old('nama', auth()->user()->name ?? '') }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">NIM (10 Digit Tel-U) *</label>
                                <input type="text" name="nim" pattern="[0-9]{10}" maxlength="10" class="form-control" value="{{ old('nim', auth()->user()->nim ?? '') }}" placeholder="1301213088" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Alasan Pemakaian *</label>
                                <textarea name="alasan" rows="2" class="form-control" placeholder="Contoh: Evakuasi banjir di sekitar gedung..." required></textarea>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Foto Atribut (Max 10MB) *</label>
                                <input type="file" name="photo" accept="image/jpeg,image/png,image/jpeg,image/webp" class="form-control" required>
                            </div>
                        </div>
                    @endauth
                </section>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
                    Belum ada data inventaris yang ditambahkan.
                </div>
            @endforelse
        </div>
    </div>

    @if ($isAdminOrDosen)
        <script>
            document.getElementById('preset-lokasi')?.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                if (!opt.value) return;
                document.getElementById('input-lokasi').value = opt.value;
                document.getElementById('input-type').value = opt.dataset.type;
            });
        </script>
    @endif
</x-app-layout>
