<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Car Eloquent model
 *
 * Represents a row in the `cars` table.
 *
 * @property int $id
 * @property string $name
 * @property string|null $registration_number
 * @property bool $is_registered
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int,\App\Models\Part> $parts
 * @property-read int|null $parts_count
 */
class Car extends Model
{
    use HasFactory;

    /**
     * SECURITY: whitelist only fields that can be mass-assigned.
     */
    protected $fillable = [
        'name',
        'registration_number',
        'is_registered',
    ];

    /**
     * Cast attributes to proper types.
     */
    protected function casts(): array
    {
        return [
            'is_registered' => 'boolean',
        ];
    }

    /**
     * Relationship: a car has many parts.
     *
     * @return HasMany<\App\Models\Part>
     */
    public function parts(): HasMany
    {
        return $this->hasMany(Part::class);
    }

    /* -----------------------------------------------------------------
     | Query Scopes (reusable query fragments for filtering/sorting)
     |------------------------------------------------------------------*/

    /**
     * Scope: fulltext-ish search by car name or registration number
     * using a simple SQL LIKE on both columns.
     *
     * Usage: Car::search('bmw')->get();
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        // If no term is provided, do not modify the query.
        if (!$term) {
            return $query;
        }

        // Escape % to prevent user-supplied wildcards from changing behavior.
        $like = '%' . str_replace('%', '\%', $term) . '%';

        // Group the OR conditions to avoid interfering with other WHERE clauses.
        return $query->where(function (Builder $q) use ($like) {
            $q->where('name', 'like', $like)
              ->orWhere('registration_number', 'like', $like);
        });
    }

    /**
     * Scope: filter by registration status (0/1).
     *
     * Accepts values from request (often strings '0'/'1'). We normalize them
     * explicitly to avoid PHP's truthy pitfalls (e.g. (bool)'1' === true).
     *
     * Usage: Car::registered('1')->get(); // only registered
     *        Car::registered('0')->get(); // only unregistered
     */
    public function scopeRegistered(Builder $query, $flag): Builder
    {
        // If the flag is not present (null or ''), do not modify the query.
        if ($flag === null || $flag === '') {
            return $query;
        }

        // Normalize to integer 0/1 for safe comparison and SQL.
        if ($flag === '0' || $flag === 0) {
            return $query->where('is_registered', 0);
        }

        if ($flag === '1' || $flag === 1 || $flag === true) {
            return $query->where('is_registered', 1);
        }

        // Fallback: cast truthy to 1, falsy to 0.
        return $query->where('is_registered', $flag ? 1 : 0);
    }
}