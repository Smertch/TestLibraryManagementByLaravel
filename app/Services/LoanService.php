<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\LoanDTO;
use App\DTO\LoanFilterDTO;
use App\Enums\LoanStatus;
use App\Models\Book;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class LoanService
{
    /**
     * @return LengthAwarePaginator<int, Loan>
     */
    public function filterLoans(LoanFilterDTO $filter, int $perPage = 10): LengthAwarePaginator
    {
        $query = Loan::with('book');

        if ($filter->readerName !== null && $filter->readerName !== '') {
            $query->where('reader_name', 'like', '%' . $filter->readerName . '%');
        }

        if ($filter->bookTitle !== null && $filter->bookTitle !== '') {
            $query->whereHas('book', function ($q) use ($filter) {
                $q->where('title', 'like', '%' . $filter->bookTitle . '%');
            });
        }

        if ($filter->loanDate !== null && $filter->loanDate !== '') {
            $query->whereDate('loan_date', $filter->loanDate);
        }

        if ($filter->status !== null) {
            $query->where('status', $filter->status);
        }

        $query->orderBy('loan_date', 'desc');

        /** @var LengthAwarePaginator<int, Loan> $loans */
        $loans = $query->paginate($perPage);

        return $loans;
    }

    public function createLoan(LoanDTO $dto): Loan
    {
        $book = Book::findOrFail($dto->bookId);

        $availableCopies = $this->getAvailableCopies($book);
        if ($availableCopies <= 0) {
            throw new \DomainException('Нет доступных экземпляров этой книги');
        }

        return Loan::create($dto->toArray());
    }

    public function returnLoan(Loan $loan): Loan
    {
        $loan->update([
            'status' => LoanStatus::RETURNED,
        ]);

        return $loan;
    }

    /**
     * @return Collection<int, array{id: int, title: string, available_copies: int}>
     */
    public function getAvailableBooks(): Collection
    {
        return Book::withCount(['loans as active_loans' => function ($query) {
            $query->where('status', '!=', LoanStatus::RETURNED);
        }])
            ->get()
            ->filter(function (Book $book): bool {
                $activeLoans = (int) ($book->getAttribute('active_loans') ?? 0);

                return $book->copies > $activeLoans;
            })
            ->map(function (Book $book): array {
                $activeLoans = (int) ($book->getAttribute('active_loans') ?? 0);

                return [
                    'id' => $book->id,
                    'title' => $book->title,
                    'available_copies' => $book->copies - $activeLoans,
                ];
            })
            ->values();
    }

    public function getAvailableCopies(Book $book): int
    {
        $activeLoans = $book->loans()->where('status', '!=', LoanStatus::RETURNED)->count();

        return max(0, $book->copies - $activeLoans);
    }

    public function updateOverdueLoans(): int
    {
        $overdueLoans = Loan::where('status', LoanStatus::ACTIVE)
            ->whereDate('due_date', '<', Carbon::today())
            ->get();

        foreach ($overdueLoans as $loan) {
            $loan->update(['status' => LoanStatus::OVERDUE]);
        }

        return $overdueLoans->count();
    }
}
