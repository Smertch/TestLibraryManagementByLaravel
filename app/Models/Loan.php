<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LoanStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $book_id
 * @property string $reader_name
 * @property Carbon $loan_date
 * @property Carbon $due_date
 * @property LoanStatus $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Book|null $book
 *
 * @method static Builder<static> active()
 * @method static Builder<static> overdue()
 */
class Loan extends Model
{
    protected $fillable = [
        'book_id', 'reader_name', 'loan_date', 'due_date', 'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'book_id' => 'integer',
            'loan_date' => 'date',
            'due_date' => 'date',
            'status' => LoanStatus::class,
        ];
    }

    // Book relationship
    /**
     * @return BelongsTo<Book, $this>
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    // Check if the loan is overdue
    public function isOverdue(): bool
    {
        return $this->status === LoanStatus::ACTIVE && Carbon::now()->gt($this->due_date);
    }

    // Automatically update status on save
    protected static function booted(): void
    {
        static::saving(function ($loan) {
            if ($loan->status === LoanStatus::ACTIVE && Carbon::now()->gt($loan->due_date)) {
                $loan->status = LoanStatus::OVERDUE;
            }
        });
    }

    // Scope for active loans
    /**
     * @param Builder<static> $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', LoanStatus::ACTIVE);
    }

    // Scope for overdue loans
    /**
     * @param Builder<static> $query
     * @return Builder<static>
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('status', LoanStatus::OVERDUE);
    }
}
