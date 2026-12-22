<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SiagaKampus') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Icons -->
        <script src="https://cdn.jsdelivr.net/npm/lucide@0.469.0/dist/umd/lucide.min.js" defer></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>[x-cloak]{display:none !important}</style>
    </head>
    <body class="h-full bg-slate-50 font-sans text-slate-800 antialiased" x-data="{ sidebarOpen: false }">
        @php
            $navUser = Auth::user();
            $isAdmin = $navUser?->hasRole('admin') ?? false;
            $peran = $navUser?->getRoleNames()->first() ?? 'pengguna';
            $inisial = $navUser
                ? collect(explode(' ', trim($navUser->name)))->filter()->take(2)
                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('')
                : 'SK';

            $ikonMenu = [
                'PBI-01' => 'user-round', 'PBI-02' => 'map-pinned', 'PBI-03' => 'key-round', 'PBI-04' => 'file-warning',
                'PBI-05' => 'clipboard-check', 'PBI-06' => 'siren', 'PBI-07' => 'route', 'PBI-08' => 'users',
                'PBI-09' => 'car', 'PBI-10' => 'scroll-text', 'PBI-11' => 'cloud-rain', 'PBI-12' => 'package',
                'PBI-13' => 'book-open', 'PBI-14' => 'chart-column', 'PBI-15' => 'megaphone',
            ];

            $sidebarMenu = $navUser
                ? collect(config('siaga_menu', []))
                    ->filter(fn ($m) => $navUser->hasAnyRole($m['roles']) && ($isAdmin || \Illuminate\Support\Facades\Route::has($m['route'])))
                    ->groupBy(fn ($m) => $m['group'] === 'Pengelolaan' ? 'Administrasi & Keamanan' : 'Pusat Operasi')
                : collect();

            $unreadNotif = 0;
            if ($navUser && \Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                $unreadNotif = $navUser->unreadNotifications()->count();
            }

            $activeSosCount = 0;
            if ($isAdmin && \Illuminate\Support\Facades\Schema::hasTable('sos_alerts')) {
                $activeSosCount = \App\Models\SOSAlert::where('status', \App\Models\SOSAlert::STATUS_ACTIVE)->count();
            }

            $pinnedBroadcast = null;
            if ($navUser && \Illuminate\Support\Facades\Schema::hasTable('broadcasts') && \Illuminate\Support\Facades\Schema::hasColumn('broadcasts', 'is_pinned')) {
                $pinnedBroadcast = \App\Models\Broadcast::where('is_pinned', true)->latest()->first();
            }
        @endphp

        {{-- Overlay sidebar (mobile) --}}
        <div x-show="sidebarOpen" x-cloak
             @click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-sm lg:hidden"
             aria-hidden="true"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-slate-900 text-slate-300 transition-transform duration-200 lg:translate-x-0">

            <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/5 px-6">
                <a href="{{ $navUser ? route('dashboard') : url('/') }}" class="flex items-center gap-3">
                    <div class="grid h-9 w-9 place-items-center rounded-xl bg-teal-500/15 text-teal-300 ring-1 ring-teal-400/30">
                        <i data-lucide="waves" class="h-5 w-5"></i>
                    </div>
                    <div class="leading-tight">
                        <p class="text-[15px] font-bold tracking-tight text-white">SiagaKampus</p>
                        <p class="text-xs text-slate-400">Telkom University</p>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false"
                        class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 hover:bg-white/10 hover:text-white lg:hidden"
                        aria-label="Tutup menu">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-6" aria-label="Menu utama">
                <div>
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-teal-500/10 text-teal-300 ring-1 ring-inset ring-teal-400/20' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <i data-lucide="layout-dashboard" class="h-[18px] w-[18px]"></i> Dashboard
                    </a>
                </div>

                @foreach ($sidebarMenu as $judulGrup => $items)
                    <div>
                        <p class="mb-2 px-3 text-xs font-semibold text-slate-500">{{ $judulGrup }}</p>
                        <ul class="space-y-1">
                            @foreach ($items as $item)
                                @php
                                    $tersedia = \Illuminate\Support\Facades\Route::has($item['route']);
                                    $aktif = $tersedia && request()->routeIs(preg_replace('/\.(index|create|show|edit)$/', '.*', $item['route']));
                                    $isDanger = ($item['accent'] ?? null) === 'danger';
                                    $ikon = $item['route'] === 'notifications.index'
                                        ? 'bell'
                                        : ($ikonMenu[$item['pbi']] ?? 'circle');
                                @endphp
                                <li>
                                    @if ($tersedia)
                                        <a href="{{ route($item['route']) }}"
                                           class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $aktif ? ($isDanger ? 'bg-rose-500/15 text-rose-300 ring-1 ring-inset ring-rose-400/30' : 'bg-teal-500/10 text-teal-300 ring-1 ring-inset ring-teal-400/20') : ($isDanger ? 'text-rose-300 hover:bg-rose-500/10 hover:text-rose-200' : 'hover:bg-white/5 hover:text-white') }}">
                                            <i data-lucide="{{ $ikon }}" class="h-[18px] w-[18px] shrink-0 {{ $aktif ? '' : ($isDanger ? 'text-rose-400' : 'text-slate-400 group-hover:text-teal-300') }}"></i>
                                            <span class="truncate">{{ $item['label'] }}</span>
                                            @if ($item['route'] === 'notifications.index')
                                                <span data-badge="unread-notif" class="ml-auto rounded-full bg-teal-500 px-2 py-0.5 text-[10px] font-bold leading-none text-white {{ $unreadNotif > 0 ? '' : 'hidden' }}">{{ $unreadNotif }}</span>
                                            @elseif ($item['route'] === 'admin.sos.index')
                                                <span data-badge="active-sos" class="ml-auto rounded-full bg-rose-600 px-2 py-0.5 text-[10px] font-bold leading-none text-white {{ $activeSosCount > 0 ? '' : 'hidden' }}">{{ $activeSosCount }}</span>
                                            @endif
                                        </a>
                                    @else
                                        <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-500" title="Fitur belum tersedia">
                                            <i data-lucide="{{ $ikon }}" class="h-[18px] w-[18px] shrink-0 text-slate-600"></i>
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
                        <p class="text-[11px] text-slate-400">Siap siaga 24/7</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main Content Shell --}}
        <div class="min-h-screen lg:pl-72">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-8">
                <button type="button"
                        @click="sidebarOpen = true"
                        :aria-expanded="sidebarOpen.toString()"
                        class="grid h-10 w-10 place-items-center rounded-xl text-slate-600 hover:bg-slate-100 lg:hidden"
                        aria-label="Buka menu">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm text-slate-500 hover:text-slate-800 sm:hidden">
                    <span class="font-bold text-slate-800">SiagaKampus</span>
                </a>

                <nav class="hidden items-center gap-2 text-sm sm:flex" aria-label="Breadcrumb">
                    <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-teal-700">SiagaKampus</a>
                    <i data-lucide="chevron-right" class="h-4 w-4 text-slate-300"></i>
                    <span class="font-semibold text-slate-700">Portal</span>
                </nav>

                <div class="ml-auto flex items-center gap-3">
                    @auth
                        @if (\Illuminate\Support\Facades\Route::has('sos.create'))
                            <a href="{{ route('sos.create') }}"
                               class="hidden items-center gap-1.5 rounded-xl bg-rose-600 px-3 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-rose-700 sm:inline-flex">
                                <i data-lucide="siren" class="h-3.5 w-3.5"></i> SOS
                            </a>
                        @endif

                        @if (\Illuminate\Support\Facades\Route::has('notifications.index'))
                            <a href="{{ route('notifications.index') }}"
                               class="relative grid h-9 w-9 place-items-center rounded-xl text-slate-600 hover:bg-slate-100"
                               aria-label="Notifikasi">
                                <i data-lucide="bell" class="h-[18px] w-[18px]"></i>
                                @if ($unreadNotif > 0)
                                    <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-teal-500"></span>
                                @endif
                            </a>
                        @endif

                        <div x-data="{ open: false }" class="relative">
                            <button type="button" @click="open = !open" @click.outside="open = false"
                                    class="flex items-center gap-2.5 rounded-xl py-1 pl-1 pr-2 hover:bg-slate-100">
                                <span class="grid h-9 w-9 place-items-center rounded-full bg-teal-600 text-sm font-bold text-white">{{ $inisial }}</span>
                                <span class="hidden text-left leading-tight sm:block">
                                    <span class="block text-sm font-semibold text-slate-800">{{ $navUser->name }}</span>
                                    <span class="block text-xs capitalize text-slate-500">{{ $peran }}</span>
                                </span>
                                <i data-lucide="chevron-down" class="hidden h-4 w-4 text-slate-400 sm:block"></i>
                            </button>

                            <div x-show="open" x-cloak x-transition
                                 class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white p-1.5 shadow-lg">
                                <div class="border-b border-slate-100 px-3 py-2">
                                    <p class="truncate text-sm font-semibold text-slate-800">{{ $navUser->name }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $navUser->email }}</p>
                                </div>
                                <div class="py-1">
                                    @if (\Illuminate\Support\Facades\Route::has('profil.show'))
                                        <a href="{{ route('profil.show') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                            <i data-lucide="id-card" class="h-4 w-4 text-slate-400"></i> Profil Kampus
                                        </a>
                                    @endif
                                    @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                            <i data-lucide="settings" class="h-4 w-4 text-slate-400"></i> Pengaturan Akun
                                        </a>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 pt-1">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50">
                                        <i data-lucide="log-out" class="h-4 w-4"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl bg-teal-600 px-4 py-2 text-xs font-bold text-white hover:bg-teal-700">Masuk</a>
                    @endauth
                </div>
            </header>

            @if ($pinnedBroadcast)
                <div x-data="{ show: true }" x-show="show" x-cloak
                     class="border-b border-amber-200 bg-amber-50 px-4 py-2.5 text-sm text-amber-900 sm:px-8">
                    <div class="mx-auto flex max-w-7xl items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="megaphone" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600"></i>
                            <p><strong class="font-bold">{{ $pinnedBroadcast->judul }}:</strong> {{ \Illuminate\Support\Str::limit($pinnedBroadcast->pesan, 180) }}</p>
                        </div>
                        <button type="button" @click="show = false" class="shrink-0 rounded-lg p-1 text-amber-700 hover:bg-amber-100" aria-label="Tutup pengumuman">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Page Heading -->
            @isset($header)
                <div class="border-b border-slate-200 bg-white">
                    <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </div>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                try { window.lucide?.createIcons(); } catch (e) {}

                @auth
                const pollPulse = async () => {
                    try {
                        const res = await fetch('{{ route('pulse') }}', { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) return;
                        const data = await res.json();
                        document.querySelectorAll('[data-badge="unread-notif"]').forEach((el) => {
                            el.textContent = data.unread_notifications;
                            el.classList.toggle('hidden', data.unread_notifications <= 0);
                        });
                        document.querySelectorAll('[data-badge="active-sos"]').forEach((el) => {
                            el.textContent = data.active_sos;
                            el.classList.toggle('hidden', data.active_sos <= 0);
                        });
                    } catch (e) {}
                };
                setInterval(pollPulse, 30000);
                @endauth
            });
        </script>
    </body>
</html>
