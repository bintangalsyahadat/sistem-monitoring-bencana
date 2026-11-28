<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'device_name',
        'location_name',
        'location_detail',
        'latitude',
        'longitude',
        'owner_id',
        'status',
        'last_seen'
    ];

    protected $casts = [
        'last_seen' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    /**
     * Cek apakah perangkat sedang aktif online (mengirim data dalam 15 detik terakhir).
     */
    public function getIsOnlineAttribute(): bool
    {
        return $this->last_seen && $this->last_seen->diffInSeconds(now()) <= 15;
    }

    /**
     * Pemilik utama perangkat (Owner).
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Pengguna yang dibagikan akses pemantauan alat ini.
     */
    public function sharedUsers()
    {
        return $this->belongsToMany(User::class, 'device_shares')
                    ->withPivot('permission', 'created_at');
    }

    /**
     * Snapshot telemetri kondisi live terkini dari 4 sensor.
     */
    public function telemetryLive()
    {
        return $this->hasOne(TelemetryLive::class, 'device_id');
    }

    /**
     * Riwayat insiden bencana yang pernah terdeteksi pada alat ini.
     */
    public function incidentLogs()
    {
        return $this->hasMany(IncidentLog::class, 'device_id');
    }

    /**
     * Scope untuk mengecek apakah user memiliki akses ke device (sebagai owner ATAU shared).
     */
    public function scopeAccessibleBy($query, $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('owner_id', $userId)
              ->orWhereHas('sharedUsers', function ($sq) use ($userId) {
                  $sq->where('users.id', $userId);
              });
        });
    }
}
