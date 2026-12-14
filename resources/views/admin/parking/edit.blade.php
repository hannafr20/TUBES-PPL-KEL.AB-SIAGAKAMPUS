<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">PBI-09 · Pengelolaan</p>
            <h2 class="text-xl font-bold text-slate-800">Ubah Zona Parkir</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.parking.update', $zone) }}"
                  class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-2">
                @csrf
                @method('PUT')

                @include('admin.parking._fields', ['zone' => $zone, 'statuses' => $statuses])

                <div class="flex gap-3 sm:col-span-2">
                    <button type="submit"
                            class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-bold text-white hover:bg-teal-700">
                        Simpan perubahan
                    </button>
                    <a href="{{ route('admin.parking.index') }}"
                       class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>