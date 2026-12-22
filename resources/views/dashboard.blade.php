{{--
    resources/views/dashboard.blade.php
    Dashboard utama SiagaKampus (layout mandiri: sidebar + topbar).
    Data diambil dari database. Kalau tabel laporan belum ada/kosong, bagian laporan memakai DATA CONTOH
    dan diberi label jelas supaya tidak tertukar dengan data asli.
--}}
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;

    $user    = Auth::user();
    $isAdmin = $user->hasRole('admin');
    $peran   = $user->getRoleNames()->first() ?? 'tanpa role';
    $inisial = collect(explode(' ', trim($user->name)))->filter()->take(2)
                ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $tz = 'Asia/Jakarta';

    /* ---------- Menu sidebar dari config/siaga_menu.php ---------- */
    $ikonMenu = [
        'PBI-01' => 'user-round', 'PBI-02' => 'map-pinned', 'PBI-03' => 'key-round', 'PBI-04' => 'file-warning',
        'PBI-05' => 'clipboard-check', 'PBI-06' => 'siren', 'PBI-07' => 'route', 'PBI-08' => 'users',
        'PBI-09' => 'car', 'PBI-10' => 'scroll-text', 'PBI-11' => 'cloud-rain', 'PBI-12' => 'package',
        'PBI-13' => 'book-open', 'PBI-14' => 'chart-column', 'PBI-15' => 'megaphone',
    ];
    $menu = collect(config('siaga_menu', []))
        ->filter(fn ($m) => $user->hasAnyRole($m['roles']) && ($isAdmin || Route::has($m['route'])))
        ->groupBy(fn ($m) => $m['group'] === 'Pengelolaan' ? 'Administrasi & Keamanan' : 'Pusat Operasi');

    /* ---------- Data laporan ---------- */
    $statusLabel = ['pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'handling' => 'Ditangani', 'resolved' => 'Selesai', 'rejected' => 'Ditolak'];
    $statusBadge = [
        'pending'  => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'verified' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'handling' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
        'resolved' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
    ];
    $statusBar = ['pending' => 'bg-amber-400', 'verified' => 'bg-sky-500', 'handling' => 'bg-indigo-500', 'resolved' => 'bg-emerald-500', 'rejected' => 'bg-rose-400'];

    $perStatus = array_fill_keys(array_keys($statusLabel), 0);
    $hari = collect(range(6, 0))->map(fn ($i) => now($tz)->subDays($i)->startOfDay());
    $tren = $hari->mapWithKeys(fn ($d) => [$d->format('Y-m-d') => 0])->all();
    $terbaru = collect();
    $contoh = true;

    try {
        if (Schema::hasTable('reports') && Schema::hasColumn('reports', 'status') && DB::table('reports')->exists()) {
            $contoh = false;

            foreach (DB::table('reports')->select('status', DB::raw('count(*) as n'))->groupBy('status')->get() as $r) {
                if (isset($perStatus[$r->status])) { $perStatus[$r->status] = (int) $r->n; }
            }

            foreach (DB::table('reports')->where('created_at', '>=', now()->subDays(8))->pluck('created_at') as $t) {
                $k = \Illuminate\Support\Carbon::parse($t)->timezone($tz)->format('Y-m-d');
                if (isset($tren[$k])) { $tren[$k]++; }
            }

            $kolom  = fn ($cands) => collect($cands)->first(fn ($c) => Schema::hasColumn('reports', $c));
            $kJudul = $kolom(['title', 'judul', 'description', 'deskripsi']);
            $kLokasi = $kolom(['location_name', 'lokasi', 'area']);

            $q = DB::table('reports')->select('reports.*')->orderByDesc('reports.created_at')->limit(6);
            if (Schema::hasColumn('reports', 'user_id')) {
                $q->leftJoin('users', 'users.id', '=', 'reports.user_id')->addSelect('users.name as pelapor');
            }
            $terbaru = $q->get()->map(fn ($r) => [
                'pelapor' => $r->pelapor ?? 'Tanpa nama',
                'judul'   => $kJudul ? \Illuminate\Support\Str::limit((string) ($r->{$kJudul} ?? ''), 48) : 'Laporan #'.$r->id,
                'lokasi'  => $kLokasi ? ($r->{$kLokasi} ?? null) : null,
                'waktu'   => \Illuminate\Support\Carbon::parse($r->created_at)->timezone($tz)->locale('id')->diffForHumans(),
                'status'  => $r->status,
            ]);
        }
    } catch (\Throwable $e) {
        $contoh = true;
    }

    if ($contoh) {
        $perStatus = ['pending' => 3, 'verified' => 2, 'handling' => 2, 'resolved' => 9, 'rejected' => 1];
        $tren = array_combine(array_keys($tren), [2, 4, 3, 6, 5, 8, 4]);
        $terbaru = collect([
            ['pelapor' => 'Nadia Aulia',  'judul' => 'Genangan 35 cm di akses Gerbang Selatan', 'lokasi' => 'Gerbang Selatan',  'waktu' => '12 menit lalu', 'status' => 'pending'],
            ['pelapor' => 'Raka Pratama', 'judul' => 'Saluran air tersumbat dekat GKU',          'lokasi' => 'Gedung GKU',        'waktu' => '1 jam lalu',    'status' => 'verified'],
            ['pelapor' => 'Dewi Lestari', 'judul' => 'Jalan menuju parkir utara tergenang',      'lokasi' => 'Parkir Utara',      'waktu' => '3 jam lalu',    'status' => 'handling'],
            ['pelapor' => 'Bagas Wijaya', 'judul' => 'Genangan di depan asrama putri',           'lokasi' => 'Asrama Putri',      'waktu' => 'Kemarin',       'status' => 'resolved'],
            ['pelapor' => 'Sari Mulyani', 'judul' => 'Foto tidak sesuai lokasi kejadian',        'lokasi' => null,                'waktu' => 'Kemarin',       'status' => 'rejected'],
        ]);
    }

    $totalLaporan = array_sum($perStatus);
    $aktif = $perStatus['pending'] + $perStatus['verified'] + $perStatus['handling'];
    [$levelTeks, $levelWarna, $levelIkon] = $aktif >= 5
        ? ['Waspada', 'bg-rose-50 text-rose-600',       'triangle-alert']
        : ($aktif >= 1 ? ['Pantau', 'bg-amber-50 text-amber-600', 'eye'] : ['Aman', 'bg-emerald-50 text-emerald-600', 'shield-check']);

    $trenLabel = $hari->map(fn ($d) => $d->locale('id')->translatedFormat('j M'))->values();
    $trenNilai = array_values($tren);

    /* ---------- Pengguna & log ---------- */
    $totalUser = 0; $perRole = collect();
    try {
        $totalUser = \App\Models\User::count();
        $perRole = \Spatie\Permission\Models\Role::withCount('users')->pluck('users_count', 'name');
    } catch (\Throwable $e) {}

    $logHariIni = null;
    try {
        if (Schema::hasTable('audit_logs')) {
            $logHariIni = DB::table('audit_logs')->where('created_at', '>=', now()->subDay())->count();
        }
    } catch (\Throwable $e) {}

    $aksiUtama = Route::has('reports.create') ? route('reports.create') : null;
    $aksiKedua = $isAdmin && Route::has('admin.reports.index')
        ? ['Verifikasi laporan', route('admin.reports.index'), 'clipboard-check']
        : ($isAdmin && Route::has('admin.users.index') ? ['Kelola pengguna', route('admin.users.index'), 'key-round'] : null);
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard · SiagaKampus</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind via CDN: langsung jalan tanpa npm run build (cocok untuk demo/presentasi). --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } }
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
</head>

<body class="h-full bg-slate-50 font-sans text-slate-800 antialiased">

{{-- Overlay sidebar (mobile) --}}
<div id="overlay" class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

{{-- ================= SIDEBAR ================= --}}
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-slate-900 text-slate-300 transition-transform duration-200 lg:translate-x-0">

    <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/5 px-6">
        <div class="grid h-9 w-9 place-items-center rounded-xl bg-teal-500/15 text-teal-300 ring-1 ring-teal-400/30">
            <i data-lucide="waves" class="h-5 w-5"></i>
        </div>
        <div class="leading-tight">
            <p class="text-[15px] font-bold tracking-tight text-white">SiagaKampus</p>
            <p class="text-xs text-slate-400">Command Portal</p>
        </div>
    </div>

    <nav class="flex-1 space-y-7 overflow-y-auto px-4 py-6">
        <div>
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 rounded-xl bg-teal-500/10 px-3 py-2.5 text-sm font-semibold text-teal-300 ring-1 ring-inset ring-teal-400/20">
                <i data-lucide="layout-dashboard" class="h-[18px] w-[18px]"></i> Dashboard
            </a>
        </div>

        @foreach ($menu as $judulGrup => $items)
            <div>
                <p class="mb-2 px-3 text-xs font-semibold text-slate-500">{{ $judulGrup }}</p>
                <ul class="space-y-1">
                    @foreach ($items as $item)
                        @php $tersedia = Route::has($item['route']); @endphp
                        <li>
                            @if ($tersedia)
                                @php
                                    $ikonItem = $item['route'] === 'notifications.index' ? 'bell' : ($ikonMenu[$item['pbi']] ?? 'circle');
                                    $isDanger = ($item['accent'] ?? null) === 'danger';
                                @endphp
                                <a href="{{ route($item['route']) }}"
                                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $isDanger ? 'text-rose-300 hover:bg-rose-500/10 hover:text-rose-200' : 'hover:bg-white/5 hover:text-white' }} {{ request()->routeIs($item['route']) ? 'bg-white/5 text-white' : '' }}">
                                    <i data-lucide="{{ $ikonItem }}" class="h-[18px] w-[18px] transition {{ $isDanger ? 'text-rose-400' : 'text-slate-400 group-hover:text-teal-300' }}"></i>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </a>
                            @else
                                <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-500" title="Fitur {{ $item['pbi'] }} belum tersedia">
                                    <i data-lucide="{{ $ikonMenu[$item['pbi']] ?? 'circle' }}" class="h-[18px] w-[18px] text-slate-600"></i>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                    <span class="ml-auto rounded-full bg-white/5 px-2 py-0.5 text-[10px] font-medium text-slate-500">Segera</span>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-white/5 p-4">
        <div class="flex items-center gap-3 rounded-xl bg-white/5 px-3 py-3">
            <span class="relative flex h-2.5 w-2.5">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span>
                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
            </span>
            <div class="leading-tight">
                <p class="text-xs font-semibold text-white">Sistem aktif</p>
                <p class="text-[11px] text-slate-400">Semua layanan berjalan</p>
            </div>
        </div>
    </div>
</aside>

{{-- ================= KONTEN ================= --}}
<div class="lg:pl-72">

    {{-- Topbar --}}
    <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-8">
        <button id="menuBtn" type="button" class="grid h-10 w-10 place-items-center rounded-xl text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
            <i data-lucide="menu" class="h-5 w-5"></i>
        </button>

        <nav class="hidden items-center gap-2 text-sm sm:flex" aria-label="Breadcrumb">
            <span class="text-slate-400">SiagaKampus</span>
            <i data-lucide="chevron-right" class="h-4 w-4 text-slate-300"></i>
            <span class="font-semibold text-slate-700">Dashboard</span>
        </nav>

        <div class="ml-auto flex items-center gap-3 sm:gap-5">
            <div class="hidden items-center gap-2 rounded-xl bg-slate-50 px-3 py-2 text-sm text-slate-600 ring-1 ring-slate-200 md:flex">
                <i data-lucide="clock-3" class="h-4 w-4 text-teal-600"></i>
                <span id="clock" class="tabular-nums">--</span>
            </div>

            <details id="profil" class="relative">
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-xl py-1 pl-1 pr-2 hover:bg-slate-100 [&::-webkit-details-marker]:hidden">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-teal-600 text-sm font-bold text-white">{{ $inisial }}</span>
                    <span class="hidden text-left leading-tight sm:block">
                        <span class="block text-sm font-semibold text-slate-800">{{ $user->name }}</span>
                        <span class="block text-xs capitalize text-slate-500">{{ $peran }}</span>
                    </span>
                    <i data-lucide="chevron-down" class="hidden h-4 w-4 text-slate-400 sm:block"></i>
                </summary>
                <div class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white p-1.5 shadow-lg">
                    <div class="px-3 py-2">
                        <p class="truncate text-sm font-semibold text-slate-800">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                    @if (Route::has('profil.show'))
                        <a href="{{ route('profil.show') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <i data-lucide="id-card" class="h-4 w-4 text-slate-400"></i> Profil Kampus
                        </a>
                    @endif
                    @if (Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <i data-lucide="settings" class="h-4 w-4 text-slate-400"></i> Pengaturan Akun
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-sm text-rose-600 hover:bg-rose-50">
                            <i data-lucide="log-out" class="h-4 w-4"></i> Keluar
                        </button>
                    </form>
                </div>
            </details>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-8">

        {{-- Header halaman --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Dashboard operasional</h1>
                <p class="mt-1.5 max-w-xl text-[15px] leading-relaxed text-slate-500">
                    Pantau laporan genangan, kondisi kesiapsiagaan, dan aktivitas sistem kampus dalam satu layar.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                @if ($aksiKedua)
                    <a href="{{ $aksiKedua[1] }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                        <i data-lucide="{{ $aksiKedua[2] }}" class="h-4 w-4"></i> {{ $aksiKedua[0] }}
                    </a>
                @endif
                @if (Route::has('sos.create'))
                    <a href="{{ route('sos.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700">
                        <i data-lucide="siren" class="h-4 w-4"></i> SOS Darurat
                    </a>
                @endif
                @if ($aksiUtama)
                    <a href="{{ $aksiUtama }}" class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                        <i data-lucide="plus" class="h-4 w-4"></i> Lapor banjir
                    </a>
                @endif
            </div>
        </div>

        @if ($contoh)
            <div class="mt-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0"></i>
                <p>Belum ada data laporan di database. Angka laporan, grafik, dan tabel di bawah memakai <strong>data contoh</strong> untuk tampilan. Data asli muncul otomatis setelah ada laporan masuk.</p>
            </div>
        @endif

        {{-- KPI --}}
        <section class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <p class="text-sm font-medium text-slate-500">Laporan menunggu verifikasi</p>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="file-clock" class="h-5 w-5"></i></span>
                </div>
                <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $perStatus['pending'] }}</p>
                <p class="mt-1.5 text-sm text-slate-500">dari {{ $totalLaporan }} laporan tercatat</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <p class="text-sm font-medium text-slate-500">Status kesiapsiagaan</p>
                    <span class="grid h-10 w-10 place-items-center rounded-xl {{ $levelWarna }}"><i data-lucide="{{ $levelIkon }}" class="h-5 w-5"></i></span>
                </div>
                <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $levelTeks }}</p>
                <p class="mt-1.5 text-sm text-slate-500">{{ $aktif }} laporan belum selesai</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <p class="text-sm font-medium text-slate-500">Pengguna terdaftar</p>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-50 text-indigo-600"><i data-lucide="users" class="h-5 w-5"></i></span>
                </div>
                <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $totalUser }}</p>
                <p class="mt-1.5 text-sm text-slate-500">
                    Admin {{ $perRole['admin'] ?? 0 }} · Dosen {{ $perRole['dosen'] ?? 0 }} · Mahasiswa {{ $perRole['mahasiswa'] ?? 0 }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <p class="text-sm font-medium text-slate-500">Log aktivitas 24 jam</p>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-teal-50 text-teal-600"><i data-lucide="activity" class="h-5 w-5"></i></span>
                </div>
                <p class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $logHariIni ?? '—' }}</p>
                <p class="mt-1.5 text-sm text-slate-500">{{ $logHariIni === null ? 'Aktif setelah fitur audit log selesai' : 'aktivitas tercatat sistem' }}</p>
            </div>
        </section>

        {{-- Grafik + status --}}
        <section class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Tren laporan genangan</h2>
                        <p class="text-sm text-slate-500">7 hari terakhir</p>
                    </div>
                    @if ($contoh)
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">Data contoh</span>
                    @endif
                </div>
                <div class="relative mt-5 h-72">
                    <canvas id="chartTren" aria-label="Grafik tren laporan 7 hari terakhir" role="img"></canvas>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-bold text-slate-900">Status penanganan</h2>
                <p class="text-sm text-slate-500">{{ $totalLaporan }} laporan</p>
                <ul class="mt-6 space-y-5">
                    @foreach ($statusLabel as $kode => $label)
                        @php $persen = $totalLaporan ? round($perStatus[$kode] / $totalLaporan * 100) : 0; @endphp
                        <li>
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">{{ $label }}</span>
                                <span class="tabular-nums text-slate-500">{{ $perStatus[$kode] }} <span class="text-slate-300">·</span> {{ $persen }}%</span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $statusBar[$kode] }}" style="width: {{ $persen }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- Tabel --}}
        <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Laporan terbaru</h2>
                    <p class="text-sm text-slate-500">Laporan genangan yang baru masuk</p>
                </div>
                <div class="flex items-center gap-3">
                    @if ($contoh)
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">Data contoh</span>
                    @endif
                    @if (Route::has('admin.reports.index') && $isAdmin)
                        <a href="{{ route('admin.reports.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-800">Lihat semua</a>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Pelapor</th>
                            <th class="px-6 py-3">Laporan</th>
                            <th class="hidden px-6 py-3 md:table-cell">Waktu</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($terbaru as $row)
                            @php
                                $ini = collect(explode(' ', trim($row['pelapor'])))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                            @endphp
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 place-items-center rounded-full bg-slate-100 text-xs font-bold text-slate-600">{{ $ini }}</span>
                                        <span class="font-semibold text-slate-800">{{ $row['pelapor'] }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-800">{{ $row['judul'] }}</p>
                                    @if ($row['lokasi'])
                                        <p class="mt-0.5 flex items-center gap-1 text-xs text-slate-500"><i data-lucide="map-pin" class="h-3 w-3"></i> {{ $row['lokasi'] }}</p>
                                    @endif
                                </td>
                                <td class="hidden whitespace-nowrap px-6 py-4 text-slate-500 md:table-cell">{{ $row['waktu'] }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusBadge[$row['status']] ?? 'bg-slate-50 text-slate-600 ring-slate-500/20' }}">
                                        {{ $statusLabel[$row['status']] ?? $row['status'] }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    @if ($isAdmin && Route::has('admin.reports.index') && ! $contoh)
                                        <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            <i data-lucide="eye" class="h-3.5 w-3.5"></i> Tinjau
                                        </a>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-300">
                                            <i data-lucide="eye" class="h-3.5 w-3.5"></i> Tinjau
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada laporan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <p class="mt-8 text-center text-xs text-slate-400">SiagaKampus · Telkom University</p>
    </main>
</div>

<script>
    // Ikon Lucide
    lucide.createIcons();

    // Sidebar mobile
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const toggle = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        overlay.classList.toggle('hidden', !open);
    };
    document.getElementById('menuBtn').addEventListener('click', () => toggle(true));
    overlay.addEventListener('click', () => toggle(false));

    // Jam real-time (WIB)
    const clock = document.getElementById('clock');
    const tick = () => {
        clock.textContent = new Date().toLocaleString('id-ID', {
            timeZone: 'Asia/Jakarta', weekday: 'short', day: 'numeric', month: 'short', year: 'numeric',
            hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
        }).replace(/\./g, ':') + ' WIB';
    };
    tick(); setInterval(tick, 1000);

    // Tutup menu profil saat klik di luar
    document.addEventListener('click', (e) => {
        const p = document.getElementById('profil');
        if (p.open && !p.contains(e.target)) p.open = false;
    });

    // Grafik tren
    const ctx = document.getElementById('chartTren').getContext('2d');
    const grad = ctx.createLinearGradient(0, 0, 0, 280);
    grad.addColorStop(0, 'rgba(13,148,136,.28)');
    grad.addColorStop(1, 'rgba(13,148,136,0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($trenLabel),
            datasets: [{
                label: 'Laporan',
                data: @json($trenNilai),
                borderColor: '#0d9488',
                backgroundColor: grad,
                fill: true,
                tension: .38,
                borderWidth: 2.5,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#0d9488',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#0f172a', padding: 10, cornerRadius: 10, displayColors: false }
            },
            scales: {
                x: { grid: { display: false }, border: { display: false }, ticks: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans' } } },
                y: { beginAtZero: true, border: { display: false }, grid: { color: '#f1f5f9' },
                     ticks: { precision: 0, color: '#94a3b8', font: { family: 'Plus Jakarta Sans' } } }
            }
        }
    });
</script>
</body>
</html>
