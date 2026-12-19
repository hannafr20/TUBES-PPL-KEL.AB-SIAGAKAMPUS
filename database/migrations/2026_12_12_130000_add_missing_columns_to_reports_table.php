<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * TPA-22 (PBI-05): lengkapi kolom tabel `reports` yang mungkin belum ada
 * (tabel ini sudah ada di database sebelum migrasi PBI-05 dibuat).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reports')) {
            return;
        }

        Schema::table('reports', function (Blueprint $table) {
            if (! Schema::hasColumn('reports', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }
            if (! Schema::hasColumn('reports', 'nama')) {
                $table->string('nama', 100)->nullable();
            }
            if (! Schema::hasColumn('reports', 'nim')) {
                $table->string('nim', 20)->nullable();
            }
            if (! Schema::hasColumn('reports', 'jurusan')) {
                $table->string('jurusan', 100)->nullable();
            }
            if (! Schema::hasColumn('reports', 'lokasi')) {
                $table->string('lokasi', 150)->nullable();
            }
            if (! Schema::hasColumn('reports', 'location_type')) {
                $table->string('location_type', 20)->nullable();
            }
            if (! Schema::hasColumn('reports', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable();
            }
            if (! Schema::hasColumn('reports', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable();
            }
            if (! Schema::hasColumn('reports', 'photo_path')) {
                $table->string('photo_path')->nullable();
            }
            if (! Schema::hasColumn('reports', 'pengaduan')) {
                $table->text('pengaduan')->nullable();
            }
            if (! Schema::hasColumn('reports', 'water_depth_cm')) {
                $table->unsignedSmallInteger('water_depth_cm')->default(0);
            }
            if (! Schema::hasColumn('reports', 'status')) {
                $table->string('status', 20)->default('pending');
            }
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
            if (! Schema::hasColumn('reports', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (! Schema::hasColumn('reports', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Sengaja kosong.
    }
};