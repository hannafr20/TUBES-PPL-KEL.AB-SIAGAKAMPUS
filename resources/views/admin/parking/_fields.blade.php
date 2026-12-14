@php
    $zone = $zone ?? null;
@endphp

<div class="sm:col-span-2">
    <label for="name" class="block text-sm font-medium text-slate-700">Nama zona</label>
    <input id="name" name="name" type="text" value="{{ old('name', $zone?->name) }}"
           class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">
    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="description" class="block text-sm font-medium text-slate-700">Keterangan (opsional)</label>
    <input id="description" name="description" type="text" value="{{ old('description', $zone?->description) }}"
           class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">
    @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="capacity" class="block text-sm font-medium text-slate-700">Kapasitas (slot)</label>
    <input id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity', $zone?->capacity) }}"
           class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">
    @error('capacity') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="occupied" class="block text-sm font-medium text-slate-700">Terisi (slot)</label>
    <input id="occupied" name="occupied" type="number" min="0" value="{{ old('occupied', $zone?->occupied ?? 0) }}"
           class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">
    @error('occupied') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="status_condition" class="block text-sm font-medium text-slate-700">Status</label>
    <select id="status_condition" name="status_condition"
            class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">
        @foreach ($statuses as $status)
            <option value="{{ $status }}" @selected(old('status_condition', $zone?->status_condition ?? 'aman') === $status)>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
    @error('status_condition') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
</div>

<div class="flex items-end">
    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
        <input type="checkbox" name="is_open" value="1"
               @checked(session()->hasOldInput() ? old('is_open') : ($zone?->is_open ?? true))
               class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
        Zona dibuka untuk parkir
    </label>
</div>