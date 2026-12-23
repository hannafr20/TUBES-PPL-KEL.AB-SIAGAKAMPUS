<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAPOR BANJIR - SiagaKampus Tel-U</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen">

    <!-- Navbar -->
    <nav class="bg-slate-900/90 backdrop-blur border-b border-slate-800 sticky top-0 z-30">
        <div class="max-w-4xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase bg-red-600 text-white rounded-full">PBI 4</span>
                <h1 class="font-extrabold text-sm sm:text-base text-white">SiagaKampus · LAPOR BANJIR</h1>
            </div>
            <div class="flex items-center gap-2 text-xs font-bold">
                <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition">
                    🏠 Dashboard
                </a>
                <a href="{{ route('inventories.index') }}" class="px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white transition">
                    🎒 Inventaris
                </a>
                <a href="{{ route('edukasi.index') }}" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white transition">
                    📚 Edukasi
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-bold">Mohon periksa kembali input Anda:</p>
                    <ul class="mt-1 list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="border-b border-slate-100 pb-4 mb-5">
                    <h3 class="text-lg font-bold text-slate-800">Formulir Laporan Genangan</h3>
                    <p class="mt-1 text-sm text-slate-500">Laporkan kondisi genangan atau banjir di area gedung, taman, maupun lapangan Telkom University.</p>
                </div>

                <form id="formLaporBanjir" action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="nama" class="block text-sm font-semibold text-slate-700">Nama Lengkap *</label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', auth()->user()->name ?? '') }}" required
                               placeholder="Masukkan nama lengkap Anda"
                               class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nim" class="block text-sm font-semibold text-slate-700">NIM (10 Digit Angka) *</label>
                            <input type="text" name="nim" id="nim" value="{{ old('nim') }}" maxlength="10" pattern="[0-9]{10}"
                                   placeholder="Contoh: 1301213088" required
                                   class="mt-1 block w-full rounded-xl border-slate-300 font-mono text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            <p id="nimError" class="mt-1 hidden text-xs text-rose-600">NIM harus tepat 10 digit angka.</p>
                        </div>

                        <div>
                            <label for="jurusan" class="block text-sm font-semibold text-slate-700">Jurusan / Program Studi *</label>
                            <select name="jurusan" id="jurusan" required
                                    class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                @php
                                    $prodiList = [
                                        'S1 Informatika',
                                        'S1 Sistem Informasi',
                                        'S1 Teknologi Informasi',
                                        'S1 Teknik Telekomunikasi',
                                        'S1 Teknik Elektro',
                                        'S1 Teknik Industri',
                                        'S1 Desain Komunikasi Visual (DKV)',
                                        'S1 MBTI',
                                    ];
                                @endphp
                                @foreach ($prodiList as $prodi)
                                    <option value="{{ $prodi }}" @selected(old('jurusan') === $prodi)>{{ $prodi }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="landmarkSelect" class="block text-sm font-semibold text-slate-700">Lokasi Terkait *</label>
                        <select id="landmarkSelect" required
                                class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            <optgroup label="Gedung Kampus">
                                <option value="Gedung Kuliah Terpadu TULT" data-type="gedung" data-lat="-6.9745" data-lng="107.6302">Gedung Kuliah Terpadu TULT</option>
                                <option value="Gedung Grha Widyatama (GKU)" data-type="gedung" data-lat="-6.9728" data-lng="107.6318">Gedung Grha Widyatama (GKU)</option>
                                <option value="Gedung Cacuk Gunawan (FRI)" data-type="gedung" data-lat="-6.9735" data-lng="107.6338">Gedung Cacuk Gunawan (FRI)</option>
                                <option value="Asrama Putri Gedung C & D" data-type="gedung" data-lat="-6.9721" data-lng="107.6325">Asrama Putri Gedung C & D</option>
                                <option value="Gedung Rektorat Bangkit" data-type="gedung" data-lat="-6.9739" data-lng="107.6308">Gedung Rektorat Bangkit</option>
                            </optgroup>
                            <optgroup label="Taman & Danau">
                                <option value="Danau Situ Techno" data-type="taman" data-lat="-6.9748" data-lng="107.6295">Danau Situ Techno</option>
                                <option value="Taman Danau Galau & Open Library" data-type="taman" data-lat="-6.9730" data-lng="107.6300">Taman Danau Galau & Open Library</option>
                            </optgroup>
                            <optgroup label="Lapangan">
                                <option value="Lapangan Merah Tel-U" data-type="lapangan" data-lat="-6.9724" data-lng="107.6292">Lapangan Merah Tel-U</option>
                                <option value="Lapangan Basket Student Center" data-type="lapangan" data-lat="-6.9718" data-lng="107.6288">Lapangan Basket Student Center</option>
                            </optgroup>
                        </select>
                        <input type="hidden" name="lokasi" id="lokasi" value="Gedung Kuliah Terpadu TULT">
                        <input type="hidden" name="location_type" id="location_type" value="gedung">
                        <input type="hidden" name="latitude" id="latitude" value="-6.9745">
                        <input type="hidden" name="longitude" id="longitude" value="107.6302">
                    </div>

                                <!-- 5. Perkiraan tinggi air (patokan visual, bukan sentimeter) -->
                <div>
                    <label for="water_level" class="block font-semibold mb-1.5 text-slate-300">Perkiraan Tinggi Air *</label>
                    <select name="water_level" id="water_level" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-red-500">
                        <option value="" disabled {{ old('water_level') ? '' : 'selected' }}>Pilih patokan tinggi air…</option>
                        @foreach (\App\Models\Report::WATER_LEVELS as $key => $level)
                            <option value="{{ $key }}" {{ old('water_level') === $key ? 'selected' : '' }}>{{ $level['label'] }}</option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-500 mt-1">Bandingkan dengan tubuh orang dewasa yang berdiri di genangan.</p>
                </div>

                <!-- 6. Upload Foto (Max 10MB) -->
                <div>
                    <label for="photo" class="block font-semibold mb-1.5 text-slate-300 flex justify-between">
                        <span>Upload Foto Bukti *</span>
                        <span class="text-[10px] text-amber-400">Format JPG/PNG/WEBP · Maksimal 10 MB</span>
                    </label>
                    <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/jpg,image/webp" required
                        class="w-full text-xs text-slate-400 bg-slate-800 border border-slate-700 rounded-xl p-1.5 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-600 file:text-white hover:file:bg-red-700 cursor-pointer">
                    <p id="photoError" class="text-[11px] text-red-400 mt-1 hidden">⚠️ Ukuran file melebihi batas 10 MB! Silakan pilih foto lain.</p>
                </div>

                <!-- 7. Pengaduan -->
                <div>
                    <label for="pengaduan" class="block font-semibold mb-1.5 text-slate-300">Pengaduan / Deskripsi Kondisi Banjir *</label>
                    <textarea name="pengaduan" id="pengaduan" rows="4" required
                        placeholder="Jelaskan kondisi genangan air, estimasi ketinggian, atau kendaraan/mahasiswa yang membutuhkan bantuan..."
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 text-white focus:outline-none focus:border-red-500">{{ old('pengaduan') }}</textarea>
                </div>

                <!-- 8. Tombol Submit -->
                <div class="pt-3 border-t border-slate-800">
                    <button type="submit" id="btnSubmit"
                        class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-extrabold text-sm rounded-2xl shadow-lg transition cursor-pointer">
                        🚨 Submit Laporan Banjir
                    </button>
                </div>
            </form>
        </div>

            @if (isset($myReports) && $myReports->isNotEmpty())
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-4">
                        <h3 class="text-base font-bold text-slate-800">Riwayat Laporan Terbaru Anda</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach ($myReports as $r)
                            @php $meta = $r->statusMeta(); @endphp
                            <div class="flex flex-wrap items-start justify-between gap-3 px-6 py-4">
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $r->lokasi }} <span class="text-xs font-normal text-slate-400">({{ ucfirst($r->location_type) }})</span></p>
                                    <p class="mt-0.5 text-sm text-slate-600">{{ $r->pengaduan }}</p>
                                    <p class="mt-1 text-xs text-slate-400">{{ $r->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-bold ring-1 ring-inset {{ $meta['badge'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}"></span>
                                    {{ $meta['label'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>

    <script>
        const landmarkSelect = document.getElementById('landmarkSelect');
        landmarkSelect?.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            document.getElementById('lokasi').value = opt.value;
            document.getElementById('location_type').value = opt.dataset.type;
            document.getElementById('latitude').value = opt.dataset.lat;
            document.getElementById('longitude').value = opt.dataset.lng;
        });

        document.getElementById('formLaporBanjir')?.addEventListener('submit', function (e) {
            const nim = document.getElementById('nim').value.trim();
            const photo = document.getElementById('photo').files[0];
            const nimErr = document.getElementById('nimError');
            const photoErr = document.getElementById('photoError');

            nimErr.classList.add('hidden');
            photoErr.classList.add('hidden');

            let invalid = false;
            if (!/^[0-9]{10}$/.test(nim)) {
                nimErr.classList.remove('hidden');
                invalid = true;
            }
            if (photo && photo.size > 10 * 1024 * 1024) {
                photoErr.classList.remove('hidden');
                invalid = true;
            }
            if (invalid) {
                e.preventDefault();
            }
        });
    </script>
</x-app-layout>
