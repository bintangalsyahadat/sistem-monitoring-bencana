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
        'api_detected',
        'gas_ppm',
        'gas_status',
        'flood_detected',
        'global_status',
        'wifi_rssi',
        'updated_at'
    ];

    protected $casts = [
        'gempa_g_force' => 'float',
        'api_detected' => 'boolean',
        'gas_ppm' => 'integer',
        'flood_detected' => 'boolean',
        'wifi_rssi' => 'integer',
        'updated_at' => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class, 'device_id');
    }
}
