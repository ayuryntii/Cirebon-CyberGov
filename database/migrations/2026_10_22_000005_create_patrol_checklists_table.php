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
        Schema::create('patrol_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
            $table->foreignId('patrol_schedule_id')->nullable()->constrained('patrol_schedules')->onDelete('set null');
            
            // Info Pegawai & Perangkat
            $table->string('employee_name');
            $table->string('field_unit')->nullable(); // Bidang / Subbag
            $table->string('device_type')->default('PC'); // PC, Laptop
            $table->string('device_ownership')->default('Kantor'); // Kantor, Pribadi
            $table->string('os_name')->default('Windows'); // Windows, MacOS, Linux, etc.
            
            // 11 Parameter Keamanan Siber (Checklist TTIS)
            $table->boolean('has_login_password')->default(false);
            $table->boolean('is_os_original')->default(false);
            $table->boolean('is_os_updated')->default(false);
            $table->boolean('is_time_synced')->default(false);
            $table->boolean('has_antivirus')->default(false);
            $table->boolean('is_antivirus_updated')->default(false);
            $table->boolean('no_password_on_desk')->default(false);
            $table->boolean('desk_clean_of_secret_docs')->default(false);
            $table->boolean('has_cctv')->default(false);
            $table->boolean('has_apar')->default(false);
            $table->boolean('has_door_access')->default(false);
            
            // Kalkulasi Kepatuhan & Risiko
            $table->decimal('compliance_score', 5, 2)->default(0.00); // 0.00 - 100.00%
            $table->enum('risk_level', ['Aman', 'Sedang', 'Rentan', 'Kritis'])->default('Sedang');
            $table->text('notes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patrol_checklists');
    }
};
