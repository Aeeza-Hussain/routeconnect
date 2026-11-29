<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a transit stop/station that can belong to multiple routes and scheduled trips.
 */
class Stop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'status',
    ];

    /**
     * Routes that include this stop.
     */
    public function routes(): BelongsToMany
    {
        return $this->belongsToMany(Route::class, 'route_stops')
            ->withPivot('id', 'stop_order')
            ->withTimestamps();
    }

    public function routeStops(): HasMany
    {
        return $this->hasMany(RouteStop::class);
    }

    public function tripStops(): HasMany
    {
        return $this->hasMany(TripStop::class);
    }

    public function isActive(): bool
    {
        return strtolower($this->status) === 'active';
    }

    /**
     * Scope a query to only include active stops.
     */
    public function scopeActive($query)
    {
        return $query->whereRaw('LOWER(status) = ?', ['active']);
    }

    /**
     * Backward-compatible accessor for city
     */
    public function getCityAttribute(): ?string
    {
        return $this->location ?? $this->name;
    }
}
