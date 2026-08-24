<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\LoanStatus;
use App\Http\Requests\LoanRequest;

readonly class LoanDTO
{
    public function __construct(
        public int $bookId,
        public string $readerName,
        public string $dueDate,
        public ?string $loanDate = null,
        public LoanStatus $status = LoanStatus::ACTIVE,
    ) {
    }

    public static function fromRequest(LoanRequest $request): self
    {
        return new self(
            bookId: (int) $request->input('book_id'),
            readerName: (string) $request->input('reader_name'),
            dueDate: (string) $request->input('due_date'),
            loanDate: now()->toDateString(),
            status: LoanStatus::ACTIVE,
        );
    }

    /**
     * @param array{book_id: int, reader_name: string, due_date: string, loan_date?: string|null, status?: LoanStatus} $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            bookId: (int) $data['book_id'],
            readerName: (string) $data['reader_name'],
            dueDate: (string) $data['due_date'],
            loanDate: isset($data['loan_date']) ? (string) $data['loan_date'] : now()->toDateString(),
            status: $data['status'] ?? LoanStatus::ACTIVE,
        );
    }

    /**
     * @return array{book_id: int, reader_name: string, due_date: string, loan_date: string|null, status: LoanStatus}
     */
    public function toArray(): array
    {
        return [
            'book_id' => $this->bookId,
            'reader_name' => $this->readerName,
            'loan_date' => $this->loanDate ?? now()->toDateString(),
            'due_date' => $this->dueDate,
            'status' => $this->status,
        ];
    }
}
