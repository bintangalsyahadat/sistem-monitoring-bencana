<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained('devices')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('permission', ['viewer', 'operator'])->default('viewer');
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['device_id', 'user_id']); // Satu user hanya punya satu status share per alat
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_shares');
    }
};
