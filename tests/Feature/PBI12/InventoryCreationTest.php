<?php

namespace Tests\Feature\PBI12;

use App\Models\User;
use App\Models\Inventory;
use App\Models\InventoryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InventoryCreationTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $role = Role::findOrCreate('admin', 'web');

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_admin_dapat_menambahkan_inventaris(): void
    {
        $user = $this->createAdmin();

        $response = $this->actingAs($user)->postJson(
            route('inventories.store'),
            [
                'lokasi' => 'Gedung Kuliah A',
                'location_type' => 'gedung',
                'latitude' => -6.9733000,
                'longitude' => 107.6305000,
                'atribut' => 'Kotak P3K',
                'jumlah' => 20,
            ]
        );

        $response->assertCreated();

        $this->assertDatabaseHas('inventories', [
            'lokasi' => 'Gedung Kuliah A',
            'location_type' => 'gedung',
        ]);

        $this->assertDatabaseHas('inventory_items', [
            'atribut' => 'Kotak P3K',
            'jumlah' => 20,
        ]);
    }

    public function test_admin_dapat_menambahkan_stok_barang_yang_sudah_ada(): void
    {
        $user = $this->createAdmin();

        $inventory = Inventory::create([
            'user_id' => $user->id,
            'lokasi' => 'Gedung Kuliah A',
            'location_type' => 'gedung',
        ]);

        $item = InventoryItem::create([
            'inventory_id' => $inventory->id,
            'atribut' => 'Kotak P3K',
            'jumlah' => 10,
            'updated_by' => $user->id,
        ]);

        $this->actingAs($user)->postJson(
            route('inventories.store'),
            [
                'lokasi' => 'Gedung Kuliah A',
                'location_type' => 'gedung',
                'atribut' => 'Kotak P3K',
                'jumlah' => 5,
            ]
        )->assertCreated();

        $this->assertDatabaseHas('inventory_items', [
            'id' => $item->id,
            'jumlah' => 15,
        ]);
    }

    public function test_jumlah_inventaris_tidak_boleh_nol(): void
    {
        $user = $this->createAdmin();

        $response = $this->actingAs($user)->postJson(
            route('inventories.store'),
            [
                'lokasi' => 'Gedung Kuliah A',
                'location_type' => 'gedung',
                'atribut' => 'Kotak P3K',
                'jumlah' => 0,
            ]
        );

        $response->assertUnprocessable();
    }

    public function test_pengguna_tanpa_role_admin_atau_dosen_ditolak_mengelola_inventaris(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(
            route('inventories.store'),
            [
                'lokasi' => 'Gedung Kuliah A',
                'location_type' => 'gedung',
                'atribut' => 'Kotak P3K',
                'jumlah' => 10,
            ]
        );

        $response->assertForbidden();
    }
}