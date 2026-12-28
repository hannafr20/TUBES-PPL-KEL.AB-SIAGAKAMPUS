<?php

namespace Tests\Feature\PBI12;

use App\Models\User;
use App\Models\Inventory;
use App\Models\InventoryItem;
use App\Models\InventoryUsage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InventoryUsageTest extends TestCase
{
    use RefreshDatabase;

    private function createInventoryData(): array
    {
        $user = User::factory()->create();

        $inventory = Inventory::create([
            'user_id' => $user->id,
            'lokasi' => 'Gedung Kuliah A',
            'location_type' => 'gedung',
            'latitude' => -6.9733000,
            'longitude' => 107.6305000,
        ]);

        $item = InventoryItem::create([
            'inventory_id' => $inventory->id,
            'atribut' => 'Kotak P3K',
            'jumlah' => 10,
            'updated_by' => $user->id,
        ]);

        return [$user, $inventory, $item];
    }

    private function validUsageData(InventoryItem $item): array
    {
        return [
            'inventory_item_id' => $item->id,
            'nama' => 'Pengguna Uji',
            'nim' => '1020224001',
            'jumlah_diambil' => 3,
            'alasan' => 'Digunakan untuk kebutuhan darurat',
            'photo' => UploadedFile::fake()->image('bukti.jpg'),
        ];
    }

    public function test_penggunaan_barang_valid_berhasil_disimpan(): void
    {
        Storage::fake('public');

        [$user, $inventory, $item] = $this->createInventoryData();

        $response = $this->actingAs($user)->postJson(
            route('inventories.usage.store', $inventory),
            $this->validUsageData($item)
        );

        $response->assertCreated();

        $this->assertDatabaseHas('inventory_usages', [
            'inventory_id' => $inventory->id,
            'inventory_item_id' => $item->id,
            'jumlah_diambil' => 3,
        ]);
    }

    public function test_stok_berkurang_sesuai_jumlah_penggunaan(): void
    {
        Storage::fake('public');

        [$user, $inventory, $item] = $this->createInventoryData();

        $this->actingAs($user)->postJson(
            route('inventories.usage.store', $inventory),
            $this->validUsageData($item)
        )->assertCreated();

        $this->assertDatabaseHas('inventory_items', [
            'id' => $item->id,
            'jumlah' => 7,
        ]);
    }

    public function test_penggunaan_melebihi_stok_ditolak(): void
    {
        Storage::fake('public');

        [$user, $inventory, $item] = $this->createInventoryData();

        $data = $this->validUsageData($item);
        $data['jumlah_diambil'] = 15;

        $response = $this->actingAs($user)->postJson(
            route('inventories.usage.store', $inventory),
            $data
        );

        $response->assertUnprocessable();

        $this->assertDatabaseHas('inventory_items', [
            'id' => $item->id,
            'jumlah' => 10,
        ]);

        $this->assertDatabaseCount('inventory_usages', 0);
    }

    public function test_jumlah_penggunaan_nol_ditolak(): void
    {
        Storage::fake('public');

        [$user, $inventory, $item] = $this->createInventoryData();

        $data = $this->validUsageData($item);
        $data['jumlah_diambil'] = 0;

        $response = $this->actingAs($user)->postJson(
            route('inventories.usage.store', $inventory),
            $data
        );

        $response->assertUnprocessable();
    }

    public function test_item_dari_lokasi_lain_ditolak(): void
    {
        Storage::fake('public');

        [$user, $inventory, $item] = $this->createInventoryData();

        $otherInventory = Inventory::create([
            'user_id' => $user->id,
            'lokasi' => 'Gedung Kuliah B',
            'location_type' => 'gedung',
        ]);

        $otherItem = InventoryItem::create([
            'inventory_id' => $otherInventory->id,
            'atribut' => 'Perban',
            'jumlah' => 5,
            'updated_by' => $user->id,
        ]);

        $data = $this->validUsageData($otherItem);

        $response = $this->actingAs($user)->postJson(
            route('inventories.usage.store', $inventory),
            $data
        );

        $response->assertUnprocessable();

        $this->assertDatabaseHas('inventory_items', [
            'id' => $otherItem->id,
            'jumlah' => 5,
        ]);
    }
}