<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Part Eloquent model
 *
 * Represents a row in the `parts` table.
 *
 * @property int $id
 * @property string $name
 * @property string $serialnumber
 * @property int $car_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read \App\Models\Car $car
 */
class Part extends Model
{
    use HasFactory;

    /**
     * SECURITY: whitelist only fields that can be mass-assigned.
     */
    protected $fillable = [
        'name',
        'serialnumber',
        'car_id',
    ];

    /**
     * Relationship: a part belongs to exactly one car.
     *
     * @return BelongsTo<\App\Models\Car, \App\Models\Part>
     */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /* -----------------------------------------------------------------
     | Query Scopes (reusable query fragments for filtering/sorting)
     |------------------------------------------------------------------*/

    /**
     * SECURITY: sanitize search input to prevent SQL injection.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) return $query;

        // Sanitize: trim, remove multiple spaces, escape wildcards
        $sanitized = trim(preg_replace('/\s+/', ' ', $term));
        $sanitized = addcslashes($sanitized, '%_');

        return $query->where(function (Builder $q) use ($sanitized) {
            $q->where('name', 'like', "%{$sanitized}%")
              ->orWhere('serialnumber', 'like', "%{$sanitized}%");
        });
    }

    /**
     * SECURITY: validate car_id is integer before querying.
     */
    public function scopeForCar(Builder $query, $carId): Builder
    {
        if (empty($carId) || !is_numeric($carId)) return $query;
        return $query->where('car_id', (int) $carId);
    }

    /**
     * SECURITY: sanitize car name before join query.
     */
    public function scopeForCarName(Builder $query, $carName): Builder
    {
        if (empty($carName)) return $query;

        // Sanitize input
        $sanitized = trim(preg_replace('/\s+/', ' ', $carName));
        $sanitized = addcslashes($sanitized, '%_');

        return $query->whereHas('car', function ($q) use ($sanitized) {
            $q->where('name', 'like', "%{$sanitized}%");
        });
    }
}