<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTO\BookDTO;
use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class BookController extends Controller
{
    public function __construct(
        private readonly BookService $bookService,
    ) {
    }

    /**
     * Display a paginated list of all books.
     * Passes the authors list for the create modal.
     */
    public function index(): View
    {
        try {
            $books = $this->bookService->getPaginatedBooks(10);
            $authors = Author::orderBy('last_name')->get();
        } catch (\Throwable $e) {
            $books = new LengthAwarePaginator([], 0, 10);
            $authors = collect();
        }

        return view('books.index', compact('books', 'authors'));
    }

    /**
     * Store a newly created book.
     */
    public function store(BookRequest $request): RedirectResponse
    {
        $dto = BookDTO::fromRequest($request);
        $book = $this->bookService->create($dto);

        return redirect()
            ->route('books.index')
            ->with('success', "Книга '{$book->title}' успешно добавлена!");
    }

    /**
     * Show book data for editing (AJAX).
     */
    public function edit(Book $book): JsonResponse
    {
        return response()->json($book);
    }

    /**
     * Update the specified book.
     */
    public function update(BookRequest $request, Book $book): RedirectResponse
    {
        $dto = BookDTO::fromRequest($request);
        $book = $this->bookService->update($book, $dto);

        return redirect()
            ->route('books.index')
            ->with('success', "Книга '{$book->title}' успешно обновлена!");
    }

    /**
     * Remove the specified book.
     * Checks if there are active loans.
     */
    public function destroy(Book $book): RedirectResponse
    {
        try {
            $bookTitle = $book->title;
            $this->bookService->delete($book);

            return redirect()
                ->route('books.index')
                ->with('success', "Книга '{$bookTitle}' успешно удалена!");
        } catch (\DomainException $e) {
            return redirect()
                ->route('books.index')
                ->with('error', "Нельзя удалить книгу '{$book->title}', так как она выдана читателям!");
        }
    }
}
