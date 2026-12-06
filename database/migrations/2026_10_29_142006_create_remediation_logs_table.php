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
        Schema::create('remediation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('security_issue_id')->constrained()->cascadeOnDelete();
            $table->text('action_taken');
            $table->string('performed_by');
            $table->string('evidence_file')->nullable();
            $table->string('status_after');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('remediation_logs');
    }
};
