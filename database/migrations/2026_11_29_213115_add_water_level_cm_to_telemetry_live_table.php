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
        Schema::table('telemetry_live', function (Blueprint $table) {
            $table->decimal('water_level_cm', 4, 1)->nullable()->after('flood_detected');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('telemetry_live', function (Blueprint $table) {
            $table->dropColumn('water_level_cm');
        });
    }
};
