<?php

declare(strict_types=1);

namespace App\DTO;

use Illuminate\Http\Request;

readonly class LoanFilterDTO
{
    public function __construct(
        public ?string $readerName = null,
        public ?string $bookTitle = null,
        public ?string $loanDate = null,
        public ?int $status = null,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            readerName: $request->filled('reader_name') ? (string) $request->input('reader_name') : null,
            bookTitle: $request->filled('book_title') ? (string) $request->input('book_title') : null,
            loanDate: $request->filled('loan_date') ? (string) $request->input('loan_date') : null,
            status: ($request->filled('status') && $request->input('status') !== '') ? (int) $request->input('status') : null,
        );
    }
}
