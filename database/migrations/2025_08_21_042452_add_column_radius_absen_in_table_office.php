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
        Schema::table('office', function (Blueprint $table) {
            $table->integer('radius_absen')->default(0)->after('long')->comment('Radius absensi dalam meter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('office', function (Blueprint $table) {
            Schema::dropIfExists('radius_absen');
        });
    }
};
