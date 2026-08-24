<?php

declare(strict_types=1);

namespace App\DTO;

use App\Http\Requests\BookRequest;

readonly class BookDTO
{
    public function __construct(
        public string $title,
        public int $publicationYear,
        public string $isbn,
        public int $authorId,
        public int $copies,
    ) {
    }

    public static function fromRequest(BookRequest $request): self
    {
        return new self(
            title: (string) $request->input('title'),
            publicationYear: (int) $request->input('publication_year'),
            isbn: (string) $request->input('isbn'),
            authorId: (int) $request->input('author_id'),
            copies: (int) $request->input('copies'),
        );
    }

    /**
     * @param array{title: string, publication_year: int, isbn: string, author_id: int, copies: int} $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) $data['title'],
            publicationYear: (int) $data['publication_year'],
            isbn: (string) $data['isbn'],
            authorId: (int) $data['author_id'],
            copies: (int) $data['copies'],
        );
    }

    /**
     * @return array{title: string, publication_year: int, isbn: string, author_id: int, copies: int}
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'publication_year' => $this->publicationYear,
            'isbn' => $this->isbn,
            'author_id' => $this->authorId,
            'copies' => $this->copies,
        ];
    }
}
