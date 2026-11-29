<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelemetryLive extends Model
{
    use HasFactory;

    protected $table = 'telemetry_live';
    protected $primaryKey = 'device_id';
    public $incrementing = false;
    public $timestamps = false; // Hanya menggunakan kolom updated_at otomatis

    protected $fillable = [
        'device_id',
        'gempa_g_force',
        'gempa_status',
        'sensor_mpu_ok',
        'api_detected',
        'sensor_flame_ok',
        'gas_ppm',
        'gas_status',
        'sensor_mq2_ok',
        'flood_detected',
        'water_level_cm',
        'sensor_flood_ok',
        'global_status',
        'wifi_rssi',
        'updated_at'
    ];

    protected $casts = [
        'gempa_g_force' => 'float',
        'sensor_mpu_ok' => 'boolean',
        'api_detected' => 'boolean',
        'sensor_flame_ok' => 'boolean',
        'gas_ppm' => 'integer',
        'sensor_mq2_ok' => 'boolean',
        'flood_detected' => 'boolean',
        'water_level_cm' => 'float',
        'sensor_flood_ok' => 'boolean',
        'wifi_rssi' => 'integer',
        'updated_at' => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class, 'device_id');
    }
}
