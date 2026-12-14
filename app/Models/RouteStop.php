<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pivot model linking a Route to an ordered Stop.
 */
class RouteStop extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_id',
        'stop_id',
        'stop_order',
    ];

    /**
     * Route associated with this stop entry.
     */
    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    /**
     * Stop associated with this route entry.
     */
    public function stop(): BelongsTo
    {
        return $this->belongsTo(Stop::class);
    }
}
