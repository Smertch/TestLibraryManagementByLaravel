<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\BookDTO;
use App\Enums\LoanStatus;
use App\Models\Book;
use Illuminate\Pagination\LengthAwarePaginator;

class BookService
{
    /**
     * @return LengthAwarePaginator<int, Book>
     */
    public function getPaginatedBooks(int $perPage = 10): LengthAwarePaginator
    {
        /** @var LengthAwarePaginator<int, Book> $books */
        $books = Book::with('author')
            ->withCount(['loans as active_loans_count' => function ($query) {
                $query->where('status', '!=', LoanStatus::RETURNED);
            }])
            ->paginate($perPage);

        return $books;
    }

    public function create(BookDTO $dto): Book
    {
        return Book::create($dto->toArray());
    }

    public function update(Book $book, BookDTO $dto): Book
    {
        $book->update($dto->toArray());

        return $book;
    }

    public function delete(Book $book): bool
    {
        $unreturnedLoans = $book->loans()->where('status', '!=', LoanStatus::RETURNED)->count();
        if ($unreturnedLoans > 0) {
            throw new \DomainException("Нельзя удалить книгу '{$book->title}', так как есть выданные экземпляры!");
        }

        return (bool) $book->delete();
    }
}
