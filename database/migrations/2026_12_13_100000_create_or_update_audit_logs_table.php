<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * TPA-28 (PBI-10): tabel audit_logs.
 * Aman untuk 3 keadaan:
 *  - tabel belum ada                  -> dibuat
 *  - tabel ada tapi KOSONG            -> dibangun ulang dengan struktur yang benar
 *  - tabel ada dan sudah berisi data  -> hanya menambah kolom yang kurang (data tidak disentuh)
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('audit_logs') && DB::table('audit_logs')->count() === 0) {
            Schema::disableForeignKeyConstraints();
            Schema::drop('audit_logs');
            Schema::enableForeignKeyConstraints();
        }

        if (! Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('action', 100)->index();
                $table->text('description')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamp('created_at')->nullable()->index();
            });

            return;
        }

        Schema::table('audit_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('audit_logs', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }
            if (! Schema::hasColumn('audit_logs', 'action')) {
                $table->string('action', 100)->nullable();
            }
            if (! Schema::hasColumn('audit_logs', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('audit_logs', 'ip_address')) {
                $table->string('ip_address', 45)->nullable();
            }
            if (! Schema::hasColumn('audit_logs', 'user_agent')) {
                $table->text('user_agent')->nullable();
            }
            if (! Schema::hasColumn('audit_logs', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Sengaja kosong: log audit tidak boleh terhapus lewat rollback.
    }
};