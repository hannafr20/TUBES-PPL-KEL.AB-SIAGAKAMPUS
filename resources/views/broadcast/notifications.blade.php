<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">PBI-15 · Informasi</p>
                <h2 class="text-xl font-bold text-slate-800">Notifikasi Broadcast</h2>
            </div>

            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="rounded-xl bg-slate-800 px-4 py-2 text-xs font-bold text-white hover:bg-slate-700">
                        Tandai semua dibaca ({{ $unreadCount }})
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @forelse ($notifications as $notification)
                @php
                    $isUnread = is_null($notification->read_at);
                    $data = $notification->data;
                @endphp
                <article class="rounded-2xl border p-5 shadow-sm {{ $isUnread ? 'border-teal-300 bg-teal-50/50' : 'border-slate-200 bg-white' }}">
                    <div class="flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                @if ($isUnread)
                                    <span class="inline-block h-2 w-2 rounded-full bg-teal-500" aria-label="Belum dibaca"></span>
                                @endif
                                <h3 class="text-base font-bold text-slate-800">{{ $data['judul'] ?? 'Pengumuman' }}</h3>
                            </div>
                            <p class="whitespace-pre-line text-sm text-slate-600">{{ $data['pesan'] ?? '' }}</p>
                            <p class="pt-1 text-xs text-slate-400">
                                {{ $notification->created_at->locale('id')->diffForHumans() }} · {{ $notification->created_at->format('d M Y H:i') }}
                            </p>
                        </div>

                        @if ($isUnread)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="rounded-lg border border-teal-200 bg-white px-3 py-1.5 text-xs font-semibold text-teal-700 hover:bg-teal-50">
                                    Tandai dibaca
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
                    Belum ada notifikasi broadcast.
                </p>
            @endforelse

            @if ($notifications->hasPages())
                <div class="pt-2">
                    {{ $notifications->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
