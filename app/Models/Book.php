<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LoanStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $title
 * @property int $publication_year
 * @property string $isbn
 * @property int $author_id
 * @property int $copies
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read int $available_copies
 * @property-read Author|null $author
 * @property-read Collection<int, Loan> $loans
 *
 * @method static Builder<static> available()
 */
class Book extends Model
{
    protected $fillable = [
        'title', 'publication_year', 'isbn', 'author_id', 'copies',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'author_id' => 'integer',
            'publication_year' => 'integer',
            'copies' => 'integer',
        ];
    }

    // Author relationship
    /**
     * @return BelongsTo<Author, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    // Loans relationship
    /**
     * @return HasMany<Loan, $this>
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // Get number of available copies
    public function getAvailableCopiesAttribute(): int
    {
        $unreturnedLoans = $this->loans()->where('status', '!=', LoanStatus::RETURNED)->count();

        return $this->copies - $unreturnedLoans;
    }

    // Check if copies are available
    public function isAvailable(): bool
    {
        return $this->available_copies > 0;
    }

    // Scope to get only available books
    /**
     * @param Builder<static> $query
     * @return Builder<static>
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->withCount(['loans as unreturned_loans' => function ($q) {
            $q->where('status', '!=', LoanStatus::RETURNED);
        }])->havingRaw('copies > unreturned_loans');
    }
}
