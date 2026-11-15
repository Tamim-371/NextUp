<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Recurring weekly break (e.g. lunch).
 * day_of_week: 0 = Sunday … 6 = Saturday.
 * start_time / end_time are clock times in the barber's local day, not UTC.
 */
class ScheduleBreak extends Model
{
    protected $table = 'breaks';

    protected $fillable = [
        'barber_id',
        'day_of_week',
        'start_time',
        'end_time',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
        ];
    }

    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }
}
