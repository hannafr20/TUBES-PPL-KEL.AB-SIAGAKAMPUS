<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * TPA-22 (PBI-05): tabel `reports` lama (kolom title/description/water_level/location point,
 * id bukan auto increment) tidak cocok dengan kode PBI-04 dan PBI-05.
 * Dibangun ulang HANYA bila tabel lama itu kosong. Bila ada isinya, berhenti dengan pesan.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('reports') && Schema::hasColumn('reports', 'title')) {
            if (DB::table('reports')->count() > 0) {
                throw new RuntimeException('Tabel reports lama masih berisi data. Hubungi PM sebelum membangun ulang.');
            }

            Schema::disableForeignKeyConstraints();
            Schema::drop('reports');
            Schema::enableForeignKeyConstraints();
        }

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
        }
    }

    public function down(): void
    {
        // Sengaja kosong.
    }
};