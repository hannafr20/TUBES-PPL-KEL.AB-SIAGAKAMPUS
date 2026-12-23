<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\InventoryItem;
use App\Models\InventoryUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $inventories = Inventory::query()
            ->with(['items' => fn ($query) => $query->orderBy('atribut'), 'usages' => fn ($query) => $query->latest()->with('item')])
            ->when($request->filled('location_type'), fn ($query) => $query->where('location_type', $request->string('location_type')->toString()))
            ->orderBy('lokasi')
            ->get();

        return view('inventaris.index', [
            'inventories' => $inventories,
            'atributList' => Inventory::ATRIBUT_LIST,
            'isAdminOrDosen' => $request->user()->hasAnyRole(['admin', 'dosen']),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeAdminOrDosen($request);

        $validated = $request->validate([
            'lokasi' => ['required', 'string', 'max:150'],
            'location_type' => ['required', Rule::in(['gedung', 'taman', 'lapangan'])],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'atribut' => ['required', Rule::in(Inventory::ATRIBUT_LIST)],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        $inventory = DB::transaction(function () use ($validated, $request) {
            $inventory = Inventory::firstOrCreate(
                ['lokasi' => $validated['lokasi'], 'location_type' => $validated['location_type']],
                [
                    'user_id' => $request->user()->id,
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                ]
            );

            if (($inventory->latitude === null || $inventory->longitude === null)
                && isset($validated['latitude'], $validated['longitude'])) {
                $inventory->update([
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                ]);
            }

            $item = InventoryItem::query()->firstOrNew([
                'inventory_id' => $inventory->id,
                'atribut' => $validated['atribut'],
            ]);
            $item->jumlah = (int) $item->jumlah + (int) $validated['jumlah'];
            $item->updated_by = $request->user()->id;
            $item->save();

            return $inventory->load('items');
        });

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Inventaris berhasil disimpan.', 'data' => $inventory], 201);
        }

        return back()->with('success', 'Inventaris berhasil ditambahkan.');
    }

    public function updateStock(Request $request, InventoryItem $item)
    {
        $this->authorizeAdminOrDosen($request);
        $validated = $request->validate(['jumlah' => ['required', 'integer', 'min:0', 'max:100000']]);

        $item->update([
            'jumlah' => $validated['jumlah'],
            'updated_by' => $request->user()->id,
        ]);

        return back()->with('success', "Stok {$item->atribut} berhasil diperbarui.");
    }

    public function getMapPoints()
    {
        $inventories = Inventory::with('items')->whereHas('items')->latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => $inventories->map(fn (Inventory $inventory) => [
                'id' => $inventory->id,
                'lokasi' => $inventory->lokasi,
                'location_type' => $inventory->location_type,
                'lat' => $inventory->latitude === null ? null : (float) $inventory->latitude,
                'lng' => $inventory->longitude === null ? null : (float) $inventory->longitude,
                'total_stok' => $inventory->items->sum('jumlah'),
                'items' => $inventory->items->map(fn (InventoryItem $item) => [
                    'id' => $item->id,
                    'atribut' => $item->atribut,
                    'jumlah' => $item->jumlah,
                ])->values(),
                'updated_at' => $inventory->updated_at?->diffForHumans(),
            ])->values(),
        ]);
    }

    public function storeUsage(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'inventory_item_id' => ['required', 'integer', 'exists:inventory_items,id'],
            'nama' => ['required', 'string', 'max:100'],
            'nim' => ['required', 'regex:/^[0-9]{10}$/'],
            'jumlah_diambil' => ['required', 'integer', 'min:1', 'max:100000'],
            'alasan' => ['required', 'string', 'min:5', 'max:2000'],
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
        ], [
            'nim.regex' => 'NIM harus terdiri dari tepat 10 digit angka.',
            'photo.max' => 'Ukuran foto maksimal 10 MB.',
        ]);

        $photoPath = $request->file('photo')->store('inventory_usages', 'public');

        try {
            $usage = DB::transaction(function () use ($validated, $inventory, $request, $photoPath) {
                $item = InventoryItem::query()
                    ->where('inventory_id', $inventory->id)
                    ->whereKey($validated['inventory_item_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $item) {
                    throw ValidationException::withMessages([
                        'inventory_item_id' => 'Atribut tidak ditemukan pada lokasi inventaris ini.',
                    ]);
                }

                if ($item->jumlah < $validated['jumlah_diambil']) {
                    throw ValidationException::withMessages([
                        'jumlah_diambil' => "Stok {$item->atribut} tidak mencukupi. Stok tersedia: {$item->jumlah}.",
                    ]);
                }

                $item->decrement('jumlah', $validated['jumlah_diambil']);

                return InventoryUsage::create([
                    'inventory_id' => $inventory->id,
                    'inventory_item_id' => $item->id,
                    'user_id' => $request->user()->id,
                    'nama' => $validated['nama'],
                    'nim' => $validated['nim'],
                    'jumlah_diambil' => $validated['jumlah_diambil'],
                    'alasan' => $validated['alasan'],
                    'photo_path' => $photoPath,
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($photoPath);
            throw $exception;
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Pemakaian berhasil dicatat dan stok diperbarui.', 'data' => $usage], 201);
        }

        return back()->with('success', 'Pemakaian atribut berhasil dicatat dan stok otomatis berkurang.');
    }

    private function authorizeAdminOrDosen(Request $request): void
    {
        abort_unless($request->user()?->hasAnyRole(['admin', 'dosen']), 403,
            'Hanya admin atau dosen yang dapat mengelola inventaris.');
    }
}
