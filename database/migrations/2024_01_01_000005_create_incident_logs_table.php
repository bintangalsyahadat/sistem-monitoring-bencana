<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incident_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained('devices')->onDelete('cascade');
            $table->enum('disaster_type', ['GEMPA', 'API', 'GAS', 'BANJIR']);
            $table->string('trigger_value', 50); // Contoh: "0.85 G", "580 PPM", "Api Terdeteksi"
            $table->enum('severity_level', ['WARNING', 'DANGER']);
            $table->text('description')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamps();

            $table->index(['device_id', 'disaster_type']);
            $table->index('recorded_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incident_logs');
    }
};
