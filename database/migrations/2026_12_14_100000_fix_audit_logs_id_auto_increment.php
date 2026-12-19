<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * TPA-28 (PBI-10): tabel audit_logs versi lama punya id tanpa AUTO_INCREMENT
 * dan ip_address/user_agent wajib diisi. Diperbaiki tanpa menghapus data.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('audit_logs') || DB::getDriverName() !== 'mysql') {
            return;
        }

        $hasPrimary = ! empty(DB::select("SHOW KEYS FROM `audit_logs` WHERE Key_name = 'PRIMARY'"));

        if (! $hasPrimary) {
            DB::statement('ALTER TABLE `audit_logs` ADD PRIMARY KEY (`id`)');
        }

        DB::statement('ALTER TABLE `audit_logs` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        DB::statement('ALTER TABLE `audit_logs` MODIFY `ip_address` VARCHAR(45) NULL');
        DB::statement('ALTER TABLE `audit_logs` MODIFY `user_agent` TEXT NULL');
    }

    public function down(): void
    {
        // Sengaja kosong.
    }
};