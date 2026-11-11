<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('telemetry_live', function (Blueprint $table) {
            // Relasi 1-to-1 dengan devices
            $table->foreignId('device_id')->primary()->constrained('devices')->onDelete('cascade');
            
            // 4 Parameter Sensor Bencana (SIMBANA)
            $table->float('gempa_g_force')->default(0.00);
            $table->enum('gempa_status', ['SAFE', 'WARNING', 'DANGER'])->default('SAFE');
            $table->boolean('api_detected')->default(false);
            $table->unsignedInteger('gas_ppm')->default(0);
            $table->enum('gas_status', ['SAFE', 'WARNING', 'DANGER'])->default('SAFE');
            $table->boolean('flood_detected')->default(false);
            
            // Status Agregat & Sinyal Jaringan
            $table->enum('global_status', ['NORMAL', 'DANGER'])->default('NORMAL');
            $table->integer('wifi_rssi')->nullable();
            
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telemetry_live');
    }
};
