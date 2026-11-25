<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    use BelongsToTenant;

    protected $fillable = ['tenant_id', 'name', 'start_time', 'break_start', 'break_end', 'end_time', 'is_night', 'grace_late_minutes'];

    protected $casts = ['is_night' => 'boolean'];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    /** Minutes late for a check-in time, after the grace period. Night shifts included. */
    public function lateMinutes(string $checkIn): int
    {
        $start = Carbon::parse($this->start_time);
        $in = Carbon::parse($checkIn);
        if ($this->is_night && $in->hour < 12) {
            $in = $in->copy()->subDay();
        }
        $late = $start->diffInMinutes($in, false);
        if ($late <= $this->grace_late_minutes) {
            return 0;
        }

        return $late - $this->grace_late_minutes;
    }

    /** Overtime minutes: check-out after scheduled end. Handles night shifts crossing midnight. */
    public function overtimeMinutes(string $checkOut): int
    {
        $end = Carbon::parse($this->end_time);
        $out = Carbon::parse($checkOut);
        if ($this->is_night && $out->hour < 12) {
            $end = $end->copy()->addDay();
        }
        $over = $end->diffInMinutes($out, false);

        return max(0, $over);
    }
}
