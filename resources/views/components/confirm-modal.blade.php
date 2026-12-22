@props([
    'action',
    'method' => 'DELETE',
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah kamu yakin ingin melanjutkan tindakan ini?',
    'confirmLabel' => 'Ya, lanjutkan',
    'buttonLabel' => 'Hapus',
    'buttonClass' => 'rounded-lg bg-rose-100 px-3 py-1 text-xs font-bold text-rose-700 hover:bg-rose-200',
    'confirmClass' => 'rounded-xl bg-rose-600 px-4 py-2 text-sm font-bold text-white hover:bg-rose-700',
])

<div x-data="{ open: false }" class="inline-block">
    <button type="button" @click="open = true" class="{{ $buttonClass }}">
        {{ $buttonLabel }}
    </button>

    <div x-show="open" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
         @keydown.escape.window="open = false">
        <div @click.outside="open = false"
             class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 text-left shadow-xl">
            <h3 class="text-base font-bold text-slate-900">{{ $title }}</h3>
            <p class="mt-2 text-sm text-slate-600">{{ $message }}</p>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" @click="open = false"
                        class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                    Batal
                </button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @if (strtoupper($method) !== 'POST')
                        @method($method)
                    @endif
                    <button type="submit" class="{{ $confirmClass }}">
                        {{ $confirmLabel }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
