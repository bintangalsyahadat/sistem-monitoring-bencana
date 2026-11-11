<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentLog extends Model
{
    use HasFactory;

    protected $table = 'incident_logs';

    protected $fillable = [
        'device_id',
        'disaster_type',
        'trigger_value',
        'severity_level',
        'description',
        'is_resolved',
        'recorded_at'
    ];

    protected $casts = [
        'is_resolved' => 'boolean',
        'recorded_at' => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class, 'device_id');
    }
}
