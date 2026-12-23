@props([
    'title' => 'SiagaKampus',
    'breadcrumb' => 'Halaman',
    'activeRoute' => '',
])
@php
    $user = Auth::user();
    $peran = $user?->getRoleNames()->first() ?? 'pengguna';
    $inisial = collect(explode(' ', trim((string) ($user?->name ?? 'SK'))))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    $ikonMenu = [
        'PBI-01' => 'user-round', 'PBI-02' => 'map-pinned', 'PBI-03' => 'key-round', 'PBI-04' => 'file-warning',
        'PBI-05' => 'clipboard-check', 'PBI-06' => 'siren', 'PBI-07' => 'route', 'PBI-08' => 'users',
        'PBI-09' => 'car', 'PBI-10' => 'scroll-text', 'PBI-11' => 'cloud-rain', 'PBI-12' => 'package',
        'PBI-13' => 'book-open', 'PBI-14' => 'chart-column', 'PBI-15' => 'map',
    ];

    $menu = collect(config('siaga_menu', []))
        ->filter(fn ($m) => $user && $user->hasAnyRole($m['roles']))
        ->groupBy(fn ($m) => $m['group'] === 'Pengelolaan' ? 'Administrasi & Keamanan' : 'Pusat Operasi');
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · SiagaKampus</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <style>
        .leaflet-container { isolation: isolate; z-index: 0; }
    </style>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } }
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
</head>

<body class="h-full bg-slate-50 font-sans text-slate-800 antialiased">

<div id="overlay" class="fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-slate-900 text-slate-300 transition-transform duration-200 lg:translate-x-0">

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
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-teal-500/10 text-teal-300 ring-1 ring-inset ring-teal-400/20' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                <i data-lucide="layout-dashboard" class="h-[18px] w-[18px]"></i> Dashboard
            </a>
        </div>

        @foreach ($menu as $judulGrup => $items)
            <div>
                <p class="mb-2 px-3 text-xs font-semibold text-slate-500">{{ $judulGrup }}</p>
                <ul class="space-y-1">
                    @foreach ($items as $item)
                        @php
                            $tersedia = Route::has($item['route']);
                            $isActive = $activeRoute === $item['route'] || request()->routeIs($item['route']);
                        @endphp
                        <li>
                            @if ($tersedia)
                                <a href="{{ route($item['route']) }}"
                                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-teal-500/10 font-semibold text-teal-300 ring-1 ring-inset ring-teal-400/20' : 'hover:bg-white/5 hover:text-white' }}">
                                    <i data-lucide="{{ $ikonMenu[$item['pbi']] ?? 'circle' }}" class="h-[18px] w-[18px] {{ $isActive ? 'text-teal-300' : 'text-slate-400 transition group-hover:text-teal-300' }}"></i>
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

<div class="lg:pl-72">
    <header class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-8">
        <button id="menuBtn" type="button" class="grid h-10 w-10 place-items-center rounded-xl text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
            <i data-lucide="menu" class="h-5 w-5"></i>
        </button>

        <nav class="hidden items-center gap-2 text-sm sm:flex" aria-label="Breadcrumb">
            <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600">SiagaKampus</a>
            <i data-lucide="chevron-right" class="h-4 w-4 text-slate-300"></i>
            <span class="font-semibold text-slate-700">{{ $breadcrumb }}</span>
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
                        <span class="block text-sm font-semibold text-slate-800">{{ $user?->name }}</span>
                        <span class="block text-xs capitalize text-slate-500">{{ $peran }}</span>
                    </span>
                    <i data-lucide="chevron-down" class="hidden h-4 w-4 text-slate-400 sm:block"></i>
                </summary>
                <div class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white p-1.5 shadow-lg">
                    <div class="px-3 py-2">
                        <p class="truncate text-sm font-semibold text-slate-800">{{ $user?->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $user?->email }}</p>
                    </div>
                    @if (Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <i data-lucide="user-round" class="h-4 w-4"></i> Profil saya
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
        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}

        <p class="mt-10 text-center text-xs text-slate-400">SiagaKampus · Telkom University</p>
    </main>
</div>

<script>
    if (window.lucide) {
        lucide.createIcons();
    }

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const toggleSidebar = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        overlay.classList.toggle('hidden', !open);
    };
    document.getElementById('menuBtn')?.addEventListener('click', () => toggleSidebar(true));
    overlay?.addEventListener('click', () => toggleSidebar(false));

    const clockEl = document.getElementById('clock');
    const updateClock = () => {
        if (!clockEl) return;
        clockEl.textContent = new Date().toLocaleString('id-ID', {
            timeZone: 'Asia/Jakarta', weekday: 'short', day: 'numeric', month: 'short', year: 'numeric',
            hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
        }).replace(/\./g, ':') + ' WIB';
    };
    updateClock();
    setInterval(updateClock, 1000);

    document.addEventListener('click', (e) => {
        const profil = document.getElementById('profil');
        if (profil && profil.open && !profil.contains(e.target)) {
            profil.open = false;
        }
    });
</script>
{{ $scripts ?? '' }}
</body>
</html>
