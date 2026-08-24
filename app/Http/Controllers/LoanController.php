<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTO\LoanDTO;
use App\DTO\LoanFilterDTO;
use App\Http\Requests\LoanRequest;
use App\Models\Loan;
use App\Services\LoanService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class LoanController extends Controller
{
    public function __construct(
        private readonly LoanService $loanService,
    ) {
    }

    /**
     * Display a paginated list of loans with filtering.
     */
    public function index(Request $request): View
    {
        $filter = LoanFilterDTO::fromRequest($request);

        try {
            $loans = $this->loanService->filterLoans($filter, 10)->appends($request->query());
            $availableBooks = $this->loanService->getAvailableBooks();
        } catch (\Throwable $e) {
            $loans = new LengthAwarePaginator([], 0, 10);
            $availableBooks = collect();
        }

        return view('loans.index', compact('loans', 'availableBooks'));
    }

    /**
     * Issue a book (create a loan record).
     */
    public function store(LoanRequest $request): RedirectResponse
    {
        $dto = LoanDTO::fromRequest($request);

        try {
            $loan = $this->loanService->createLoan($dto);
            $bookTitle = $loan->book ? $loan->book->title : 'Книга';

            return redirect()
                ->route('loans.index')
                ->with('success', "Книга '{$bookTitle}' выдана читателю {$dto->readerName}!");
        } catch (\DomainException $e) {
            return redirect()
                ->back()
                ->withErrors(['book_id' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Return a book (update loan status).
     */
    public function destroy(Loan $loan): RedirectResponse
    {
        $bookTitle = $loan->book ? $loan->book->title : 'Книга';
        $readerName = $loan->reader_name;

        $this->loanService->returnLoan($loan);

        return redirect()
            ->route('loans.index')
            ->with('success', "Книга '{$bookTitle}' возвращена читателем {$readerName}!");
    }

    /**
     * Get list of books with available copies (for modal).
     */
    public function availableBooks(): JsonResponse
    {
        try {
            $books = $this->loanService->getAvailableBooks();
        } catch (\Throwable $e) {
            $books = collect();
        }

        return response()->json($books);
    }

    /**
     * Command/action to update overdue loan statuses.
     * Can be run on schedule or manually.
     */
    public function updateOverdueStatuses(): JsonResponse
    {
        $updatedCount = $this->loanService->updateOverdueLoans();

        return response()->json([
            'message' => "Обновлено {$updatedCount} просроченных выдач",
        ]);
    }
}
