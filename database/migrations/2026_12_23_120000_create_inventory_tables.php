<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('inventories')) {
            Schema::create('inventories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('lokasi', 150);
                $table->string('location_type', 20);
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->unique(['lokasi', 'location_type'], 'inventories_location_unique');
            });
        }

        if (! Schema::hasTable('inventory_items')) {
            Schema::create('inventory_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('inventory_id')->constrained('inventories')->cascadeOnDelete();
                $table->string('atribut', 100);
                $table->unsignedInteger('jumlah')->default(0);
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->unique(['inventory_id', 'atribut'], 'inventory_items_inventory_atribut_unique');
            });
        }

        if (! Schema::hasTable('inventory_usages')) {
            Schema::create('inventory_usages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('inventory_id')->constrained('inventories')->cascadeOnDelete();
                $table->foreignId('inventory_item_id')->constrained('inventory_items')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('nama', 100);
                $table->string('nim', 20);
                $table->unsignedInteger('jumlah_diambil')->default(1);
                $table->text('alasan');
                $table->string('photo_path');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_usages');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('inventories');
    }
};
