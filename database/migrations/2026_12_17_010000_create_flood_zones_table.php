<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('flood_zones')) {
            return;
        }

        Schema::create('flood_zones', function (Blueprint $table) {
            $table->id();
            $table->string('area_code', 20)->nullable();
            $table->string('name');
            $table->string('risk_level', 20)->default('sedang');
            $table->string('status', 20)->default('waspada');
            $table->unsignedInteger('water_level_cm')->default(0);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->unsignedInteger('radius_meters')->default(100);
            $table->text('description')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flood_zones');
    }
};
