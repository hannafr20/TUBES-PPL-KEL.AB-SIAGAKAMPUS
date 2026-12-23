<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sar_assignments')) {
            return;
        }

        Schema::create('sar_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->nullable();
            $table->string('title');
            $table->foreignId('assignee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('flood_zone_id')->nullable()->constrained('flood_zones')->nullOnDelete();
            $table->unsignedBigInteger('report_id')->nullable()->index();
            $table->string('location_name');
            $table->string('priority', 20)->default('sedang');
            $table->string('status', 20)->default('ditugaskan');
            $table->text('instructions')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sar_assignments');
    }
};
