<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">PBI-06 · Dispatch SOS</p>
                <h2 class="text-xl font-bold text-slate-800">Detail Sinyal SOS #{{ $sosAlert->id }}</h2>
            </div>
            <a href="{{ route('admin.sos.index') }}"
               class="rounded-xl bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-200">
                ← Kembali ke Antrian
            </a>
        </div>
    </x-slot>

    @php $meta = $sosAlert->statusMeta(); @endphp

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2">
                {{-- Informasi Sinyal --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-800">Informasi Sinyal</h3>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold ring-1 ring-inset {{ $meta['badge'] }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}"></span>
                            {{ $meta['label'] }}
                        </span>
                    </div>

                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-slate-500">Lokasi</dt>
                            <dd class="font-semibold text-slate-800">{{ $sosAlert->lokasi }}</dd>
                        </div>
                        @if ($sosAlert->latitude !== null && $sosAlert->longitude !== null)
                            <div>
                                <dt class="text-xs text-slate-500">Koordinat GPS</dt>
                                <dd class="font-mono text-xs text-slate-700">
                                    {{ $sosAlert->latitude }}, {{ $sosAlert->longitude }}
                                    <a href="https://www.google.com/maps?q={{ $sosAlert->latitude }},{{ $sosAlert->longitude }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="ms-2 font-sans font-semibold text-teal-700 underline">
                                        Buka Peta
                                    </a>
                                </dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-xs text-slate-500">Detail Situasi</dt>
                            <dd class="whitespace-pre-line text-slate-700">{{ $sosAlert->pesan ?: 'Tidak ada pesan tambahan.' }}</dd>
                        </div>
                        <div class="grid grid-cols-2 gap-3 pt-2 text-xs text-slate-500">
                            <div>
                                <dt>Dikirim</dt>
                                <dd class="font-medium text-slate-700">{{ $sosAlert->created_at->format('d M Y H:i') }}</dd>
                            </div>
                            @if ($sosAlert->dispatched_at)
                                <div>
                                    <dt>Ditugaskan</dt>
                                    <dd class="font-medium text-slate-700">{{ $sosAlert->dispatched_at->format('d M Y H:i') }}</dd>
                                </div>
                            @endif
                            @if ($sosAlert->resolved_at)
                                <div>
                                    <dt>Selesai</dt>
                                    <dd class="font-medium text-slate-700">{{ $sosAlert->resolved_at->format('d M Y H:i') }}</dd>
                                </div>
                            @endif
                            @if ($sosAlert->handler)
                                <div>
                                    <dt>Ditangani oleh</dt>
                                    <dd class="font-medium text-slate-700">{{ $sosAlert->handler->name }}</dd>
                                </div>
                            @endif
                        </div>
                    </dl>
                </section>

                {{-- Pelapor & Kontak Darurat --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                    <h3 class="text-base font-bold text-slate-800">Identitas Pelapor</h3>
                    <dl class="space-y-2 text-sm">
                        <div>
                            <dt class="text-xs text-slate-500">Nama</dt>
                            <dd class="font-semibold text-slate-800">{{ $sosAlert->user?->name ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Email</dt>
                            <dd class="text-slate-700">{{ $sosAlert->user?->email ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">No. HP / NIM</dt>
                            <dd class="text-slate-700">{{ $sosAlert->user?->phone ?? '—' }} · {{ $sosAlert->user?->nim ?? '—' }}</dd>
                        </div>
                    </dl>

                    @if ($sosAlert->user && $sosAlert->user->emergencyContacts->isNotEmpty())
                        <div class="border-t border-slate-100 pt-4">
                            <h4 class="text-xs font-bold uppercase tracking-wide text-slate-500">Kontak Darurat</h4>
                            <ul class="mt-2 space-y-2 text-sm">
                                @foreach ($sosAlert->user->emergencyContacts as $contact)
                                    <li class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $contact->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $contact->relationship }}</p>
                                        </div>
                                        <span class="font-mono text-xs font-semibold text-teal-700">{{ $contact->phone }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>
            </div>

            {{-- Form Dispatch / Update Status --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-base font-bold text-slate-800">Penugasan & Pembaruan Status</h3>

                <form method="POST" action="{{ route('admin.sos.dispatch', $sosAlert) }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="status" class="block text-sm font-semibold text-slate-700">Status</label>
                            <select id="status" name="status" required
                                    class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                @foreach (\App\Models\SOSAlert::STATUSES as $key => $info)
                                    <option value="{{ $key }}" @selected(old('status', $sosAlert->status) === $key)>
                                        {{ $info['label'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <p role="alert" class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="responder_name" class="block text-sm font-semibold text-slate-700">Nama Tim / Petugas</label>
                            <input id="responder_name" name="responder_name" type="text"
                                   value="{{ old('responder_name', $sosAlert->responder_name) }}" maxlength="120"
                                   placeholder="Contoh: Tim Evakuasi A / Satpam Tel-U"
                                   class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            @error('responder_name')
                                <p role="alert" class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="dispatch_note" class="block text-sm font-semibold text-slate-700">Catatan Penanganan</label>
                        <textarea id="dispatch_note" name="dispatch_note" rows="3" maxlength="1000"
                                  placeholder="Instruksi untuk pelapor atau laporan singkat hasil penanganan..."
                                  class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-teal-500 focus:ring-teal-500">{{ old('dispatch_note', $sosAlert->dispatch_note) }}</textarea>
                        @error('dispatch_note')
                            <p role="alert" class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-teal-700">
                            Simpan Pembaruan
                        </button>
                    </div>
                </form>
            </section>

        </div>
    </div>
</x-app-layout>
