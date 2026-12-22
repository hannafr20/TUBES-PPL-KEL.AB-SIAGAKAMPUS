<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('broadcasts')) {
            Schema::create('broadcasts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
                $table->string('judul', 150);
                $table->text('pesan');
                $table->json('target_roles');
                $table->unsignedInteger('recipients_count')->default(0);
                $table->timestamps();
            });

            return;
        }

        Schema::table('broadcasts', function (Blueprint $table) {
            if (! Schema::hasColumn('broadcasts', 'sender_id')) {
                $table->foreignId('sender_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('broadcasts', 'judul')) {
                $table->string('judul', 150)->after('sender_id');
            }
            if (! Schema::hasColumn('broadcasts', 'pesan')) {
                $table->text('pesan')->after('judul');
            }
            if (! Schema::hasColumn('broadcasts', 'target_roles')) {
                $table->json('target_roles')->after('pesan');
            }
            if (! Schema::hasColumn('broadcasts', 'recipients_count')) {
                $table->unsignedInteger('recipients_count')->default(0)->after('target_roles');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('broadcasts')) {
            return;
        }

        Schema::table('broadcasts', function (Blueprint $table) {
            foreach (['recipients_count', 'target_roles', 'pesan', 'judul'] as $column) {
                if (Schema::hasColumn('broadcasts', $column)) {
                    $table->dropColumn($column);
                }
            }

            if (Schema::hasColumn('broadcasts', 'sender_id')) {
                $table->dropConstrainedForeignId('sender_id');
            }
        });
    }
};
