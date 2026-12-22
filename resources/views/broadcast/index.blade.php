<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">PBI-15 · Pengelolaan</p>
            <h2 class="text-xl font-bold text-slate-800">Broadcast Pesan</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs text-slate-500">Total broadcast</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs text-slate-500">Total penerima</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">{{ $stats['recipients'] }}</p>
                </div>
                <div class="rounded-2xl border border-teal-200 bg-teal-50 p-4 shadow-sm">
                    <p class="text-xs text-teal-700">Dikirim hari ini</p>
                    <p class="mt-1 text-2xl font-bold text-teal-800">{{ $stats['today'] }}</p>
                </div>
            </div>

            {{-- Form Kirim Broadcast --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-base font-bold text-slate-800">Kirim Broadcast Baru</h3>
                <p class="mt-1 text-sm text-slate-500">Pesan akan masuk ke kotak notifikasi setiap pengguna dengan role yang dipilih.</p>

                <form method="POST" action="{{ route('admin.broadcast.store') }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="judul" class="block text-sm font-semibold text-slate-700">Judul</label>
                        <input id="judul" name="judul" type="text" value="{{ old('judul') }}" required maxlength="150"
                               placeholder="Contoh: Peringatan Hujan Lebat Sore Ini"
                               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                        @error('judul')
                            <p role="alert" class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="pesan" class="block text-sm font-semibold text-slate-700">Isi Pesan</label>
                        <textarea id="pesan" name="pesan" rows="4" required maxlength="2000"
                                  placeholder="Tulis informasi atau instruksi evakuasi secara singkat dan jelas..."
                                  class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">{{ old('pesan') }}</textarea>
                        @error('pesan')
                            <p role="alert" class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <span class="block text-sm font-semibold text-slate-700">Target Penerima</span>
                        @php $selectedRoles = old('target_roles', []); @endphp
                        <div class="mt-2 flex flex-wrap gap-3">
                            @forelse ($roles as $role)
                                <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                                    <input type="checkbox" name="target_roles[]" value="{{ $role }}"
                                           @checked(in_array($role, $selectedRoles, true))
                                           class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                                    <span>{{ ucfirst($role) }}</span>
                                </label>
                            @empty
                                <p class="text-sm text-slate-500">Belum ada role terdaftar.</p>
                            @endforelse
                        </div>
                        @error('target_roles')
                            <p role="alert" class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                        @error('target_roles.*')
                            <p role="alert" class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-slate-700">
                            <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned'))
                                   class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            <span>Sematkan sebagai banner peringatan di seluruh aplikasi</span>
                        </label>
                        <button type="submit"
                                class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-teal-700">
                            Kirim Broadcast
                        </button>
                    </div>
                </form>
            </div>

            {{-- Riwayat Broadcast --}}
            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-base font-bold text-slate-800">Riwayat Broadcast</h3>
                </div>
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Judul & Pesan</th>
                            <th class="px-4 py-3">Target Role</th>
                            <th class="px-4 py-3">Penerima</th>
                            <th class="px-4 py-3">Pengirim</th>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3 text-right">Banner</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($broadcasts as $broadcast)
                            <tr>
                                <td class="px-6 py-4 align-top">
                                    <p class="flex items-center gap-2 font-semibold text-slate-800">
                                        <span>{{ $broadcast->judul }}</span>
                                        @if ($broadcast->is_pinned)
                                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800">Disematkan</span>
                                        @endif
                                    </p>
                                    <p class="mt-1 max-w-md whitespace-pre-line text-xs text-slate-500">{{ $broadcast->pesan }}</p>
                                </td>
                                <td class="px-4 py-4 align-top">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($broadcast->target_roles ?? [] as $role)
                                            <span class="rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-800">
                                                {{ ucfirst($role) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-4 align-top font-semibold text-slate-700">
                                    {{ $broadcast->recipients_count }} pengguna
                                </td>
                                <td class="px-4 py-4 align-top text-slate-600">
                                    {{ $broadcast->sender?->name ?? 'Sistem' }}
                                </td>
                                <td class="px-4 py-4 align-top text-xs text-slate-500">
                                    {{ $broadcast->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-4 py-4 align-top text-right">
                                    <form method="POST" action="{{ route('admin.broadcast.pin', $broadcast) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-lg px-2.5 py-1 text-xs font-bold {{ $broadcast->is_pinned ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                            {{ $broadcast->is_pinned ? 'Lepas' : 'Sematkan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada broadcast yang dikirim.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($broadcasts->hasPages())
                    <div class="border-t border-slate-200 px-6 py-4">
                        {{ $broadcasts->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
