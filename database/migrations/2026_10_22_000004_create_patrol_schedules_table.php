<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patrol_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
            $table->foreignId('team_id')->nullable()->constrained('teams')->onDelete('set null');
            $table->string('date_label'); // e.g. "21 OKTOBER"
            $table->string('day_name')->default('Rabu'); // e.g. "Rabu", "Kamis"
            $table->date('scheduled_date')->nullable();
            $table->enum('status', ['Terjadwal', 'Sedang Berlangsung', 'Selesai', 'Dibatalkan'])->default('Terjadwal');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patrol_schedules');
    }
};
