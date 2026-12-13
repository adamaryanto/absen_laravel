<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'employee_id', 'date', 'check_in', 'check_out',
        'check_in_lat', 'check_in_lng', 'check_out_lat', 'check_out_lng',
        'check_in_photo_path', 'check_out_photo_path', 'within_geofence',
        'gps_accuracy_m', 'gps_speed_mps', 'gps_recorded_at', 'device_id', 'suspicious', 'suspicious_reason',
        'suspicious_reviewed_at', 'suspicious_review_note',
        'late_minutes', 'overtime_minutes', 'status', 'source', 'auto_checkout', 'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'within_geofence' => 'boolean',
        'auto_checkout' => 'boolean',
        'gps_recorded_at' => 'datetime',
        'suspicious' => 'boolean',
        'suspicious_reviewed_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function isLate(): bool
    {
        return $this->late_minutes > 0;
    }
}
