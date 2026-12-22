<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('broadcasts') && ! Schema::hasColumn('broadcasts', 'is_pinned')) {
            Schema::table('broadcasts', function (Blueprint $table) {
                $table->boolean('is_pinned')->default(false)->after('recipients_count');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('broadcasts') && Schema::hasColumn('broadcasts', 'is_pinned')) {
            Schema::table('broadcasts', function (Blueprint $table) {
                $table->dropColumn('is_pinned');
            });
        }
    }
};
