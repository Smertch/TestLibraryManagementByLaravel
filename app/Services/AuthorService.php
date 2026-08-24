<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\AuthorDTO;
use App\Models\Author;
use Illuminate\Pagination\LengthAwarePaginator;

class AuthorService
{
    /**
     * @return LengthAwarePaginator<int, Author>
     */
    public function getPaginatedAuthors(int $perPage = 10): LengthAwarePaginator
    {
        /** @var LengthAwarePaginator<int, Author> $authors */
        $authors = Author::withCount('books')
            ->with('books')
            ->paginate($perPage);

        return $authors;
    }

    public function create(AuthorDTO $dto): Author
    {
        return Author::create($dto->toArray());
    }

    public function update(Author $author, AuthorDTO $dto): Author
    {
        $author->update($dto->toArray());

        return $author;
    }

    public function delete(Author $author): bool
    {
        if ($author->books()->count() > 0) {
            throw new \DomainException('Нельзя удалить автора, у которого есть книги!');
        }

        return (bool) $author->delete();
    }
}
