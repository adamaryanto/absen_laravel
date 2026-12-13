<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityReport extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'employee_id',
        'activity_date',
        'title',
        'description',
        'minutes',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
