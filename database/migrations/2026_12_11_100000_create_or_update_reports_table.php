<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * TPA-22 (PBI-05)
 * Tabel `reports` belum punya migrasi di repo (migrasi PBI-04 kosong),
 * jadi migrasi ini AMAN dipakai di dua keadaan:
 *  - tabel belum ada  -> dibuat lengkap
 *  - tabel sudah ada (mis. dibuat manual) -> hanya menambah kolom yang kurang
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reports')) {
            Schema::create('reports', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('nama', 100);
                $table->string('nim', 20)->nullable();
                $table->string('jurusan', 100)->nullable();
                $table->string('lokasi', 150);
                $table->string('location_type', 20)->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->string('photo_path')->nullable();
                $table->text('pengaduan');
                $table->unsignedSmallInteger('water_depth_cm')->default(0);
                $table->string('status', 20)->default('pending')->index();
                $table->text('rejection_reason')->nullable();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });

            return;
        }

        // Tabel sudah ada: lengkapi kolom PBI-05 yang belum ada.
        Schema::table('reports', function (Blueprint $table) {
            if (! Schema::hasColumn('reports', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }
            if (! Schema::hasColumn('reports', 'reviewed_by')) {
                $table->unsignedBigInteger('reviewed_by')->nullable();
            }
            if (! Schema::hasColumn('reports', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable();
            }
            if (! Schema::hasColumn('reports', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        // Sengaja kosong: tabel ini dipakai fitur PBI-04, jangan di-drop dari sini.
    }
};
