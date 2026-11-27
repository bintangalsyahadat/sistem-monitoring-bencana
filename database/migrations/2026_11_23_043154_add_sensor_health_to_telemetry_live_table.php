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
            // Flag status kesehatan koneksi fisik hardware sensor (Health/Diagnostic)
            $table->boolean('sensor_mpu_ok')->default(true)->after('gempa_status');
            $table->boolean('sensor_flame_ok')->default(true)->after('api_detected');
            $table->boolean('sensor_mq2_ok')->default(true)->after('gas_status');
            $table->boolean('sensor_flood_ok')->default(true)->after('flood_detected');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('telemetry_live', function (Blueprint $table) {
            $table->dropColumn([
                'sensor_mpu_ok',
                'sensor_flame_ok',
                'sensor_mq2_ok',
                'sensor_flood_ok'
            ]);
        });
    }
};
