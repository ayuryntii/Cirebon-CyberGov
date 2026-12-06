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
        Schema::table('departments', function (Blueprint $table) {
            $table->string('type')->default('dinas')->after('code'); // dinas, badan, kecamatan
            $table->string('it_pic_name')->nullable()->after('head_of_department');
            $table->string('it_pic_phone')->nullable()->after('it_pic_name');
            $table->string('it_pic_email')->nullable()->after('it_pic_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn(['type', 'it_pic_name', 'it_pic_phone', 'it_pic_email']);
        });
    }
};
