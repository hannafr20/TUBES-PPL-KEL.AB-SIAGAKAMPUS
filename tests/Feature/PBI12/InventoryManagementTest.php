<?php

namespace Tests\Feature\PBI12;

use App\Models\Inventory;
use App\Models\InventoryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InventoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        Role::findOrCreate($role, 'web');

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function validData(): array
    {
        return [
            'lokasi' => 'Gedung Bangkit',
            'location_type' => 'gedung',
            'atribut' => 'Perahu Karet',
            'jumlah' => 10,
        ];
    }

    public function test_admin_bisa_menambah_inventaris(): void
    {
        $this->actingAs($this->userWithRole('admin'))
            ->post('/inventaris', $this->validData())
            ->assertRedirect();

        $this->assertDatabaseHas('inventories', [
            'lokasi' => 'Gedung Bangkit',
        ]);

        $this->assertDatabaseHas('inventory_items', [
            'atribut' => 'Perahu Karet',
            'jumlah' => 10,
        ]);
    }

    public function test_dosen_bisa_menambah_inventaris(): void
    {
        $this->actingAs($this->userWithRole('dosen'))
            ->post('/inventaris', $this->validData())
            ->assertRedirect();

        $this->assertDatabaseHas('inventory_items', [
            'atribut' => 'Perahu Karet',
            'jumlah' => 10,
        ]);
    }

    public function test_jumlah_barang_tidak_valid_ditolak(): void
    {
        $data = $this->validData();
        $data['jumlah'] = -5;

        $this->actingAs($this->userWithRole('admin'))
            ->post('/inventaris', $data)
            ->assertSessionHasErrors('jumlah');

        $this->assertDatabaseCount('inventory_items', 0);
    }

    public function test_penambahan_barang_yang_sama_meningkatkan_stok(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post('/inventaris', $this->validData());

        $data = $this->validData();
        $data['jumlah'] = 5;

        $this->actingAs($admin)
            ->post('/inventaris', $data);

        $this->assertDatabaseHas('inventory_items', [
            'atribut' => 'Perahu Karet',
            'jumlah' => 15,
        ]);
    }

    public function test_admin_bisa_memperbarui_stok(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post('/inventaris', $this->validData());

        $item = InventoryItem::firstOrFail();

        $this->actingAs($admin)
            ->patch('/inventaris/items/' . $item->id, [
                'jumlah' => 20,
            ])
            ->assertRedirect();

        $this->assertSame(20, $item->fresh()->jumlah);
    }
}