<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Administrasi & Keamanan</p>
            <h2 class="text-xl font-bold text-slate-800">Manajemen Role Pengguna</h2>
        </div>
    </x-slot>

    @php
        $roleBadges = [
            'admin' => 'bg-rose-100 text-rose-800 ring-rose-200',
            'dosen' => 'bg-sky-100 text-sky-800 ring-sky-200',
            'mahasiswa' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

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
            @if ($errors->any())
                <div role="alert" class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Pencarian --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-2 sm:flex-row">
                    <div class="relative flex-1 min-w-0">
                        <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari nama atau email pengguna..."
                               class="block w-full rounded-xl border-slate-300 pl-10 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit"
                                class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-teal-700">
                            Cari
                        </button>
                        @if (request('q'))
                            <a href="{{ route('admin.users.index') }}"
                               class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-200">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Pengguna --}}
            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Role saat ini</th>
                            <th class="px-5 py-3">Ubah role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            @php
                                $currentRole = $user->getRoleNames()->first();
                                $badgeClass = $roleBadges[$currentRole] ?? 'bg-slate-100 text-slate-600 ring-slate-200';
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $user->name }}</td>
                                <td class="px-4 py-3.5 text-slate-600">{{ $user->email }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold capitalize ring-1 ring-inset {{ $badgeClass }}">
                                        {{ $currentRole ?? 'Belum ada' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" aria-label="Pilih role untuk {{ $user->name }}"
                                                class="rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                            @foreach ($roles as $role)
                                                <option value="{{ $role }}" @selected($user->hasRole($role))>{{ ucfirst($role) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit"
                                                class="rounded-xl bg-slate-900 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-slate-700">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                                <td class="p-3">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="text-indigo-600 hover:underline">Edit</a>
                                        @if ($user->is(auth()->user()))
                                            <span class="text-xs text-gray-400">Akun Anda</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('Hapus akun ini? Akun tidak dapat login lagi.')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:underline">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-500">Tidak ada pengguna ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($users->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
