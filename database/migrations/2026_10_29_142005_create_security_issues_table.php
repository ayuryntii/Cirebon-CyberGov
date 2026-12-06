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
        Schema::create('security_issues', function (Blueprint $table) {
            $table->id();
            $table->string('issue_code')->unique(); // e.g. ISS-2026-001
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patrol_checklist_id')->nullable()->constrained()->nullOnDelete();
            $table->string('category'); // Sistem Operasi, Antivirus & Proteksi, Keamanan Meja & Password, Keamanan Fisik & Fasilitas
            $table->string('title');
            $table->text('description');
            $table->string('device_info')->nullable(); // e.g. PC Dell - Bidang Pendidikan Dasar
            $table->string('severity')->default('Sedang'); // Kritis, Tinggi, Sedang, Rendah
            $table->string('status')->default('Baru'); // Baru, Diproses, Selesai, Terverifikasi
            $table->string('assigned_to')->nullable(); // PIC IT Instansi
            $table->string('reported_by')->default('Tim Patroli TTIS Diskominfo');
            $table->date('due_date')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->string('verified_by')->nullable();
            $table->text('verification_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('security_issues');
    }
};
