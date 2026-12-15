<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Represents a scheduled stop along a specific Trip, including its order and expected arrival time.
 */
class TripStop extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'stop_id',
        'stop_order',
        'expected_time',
    ];

    /**
     * Trip that this scheduled stop belongs to.
     */
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    /**
     * Stop referenced by this trip stop entry.
     */
    public function stop(): BelongsTo
    {
        return $this->belongsTo(Stop::class);
    }
}
