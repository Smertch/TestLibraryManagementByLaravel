<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTO\AuthorDTO;
use App\Http\Requests\AuthorRequest;
use App\Models\Author;
use App\Services\AuthorService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class AuthorController extends Controller
{
    public function __construct(
        private readonly AuthorService $authorService,
    ) {
    }

    /**
     * Display a paginated list of authors with books count.
     */
    public function index(): View
    {
        try {
            $authors = $this->authorService->getPaginatedAuthors(10);
        } catch (\Throwable $e) {
            $authors = new LengthAwarePaginator([], 0, 10);
        }

        return view('authors.index', compact('authors'));
    }

    /**
     * Store a newly created author.
     */
    public function store(AuthorRequest $request): RedirectResponse
    {
        $dto = AuthorDTO::fromRequest($request);
        $author = $this->authorService->create($dto);

        return redirect()
            ->route('authors.index')
            ->with('success', "Автор '{$author->full_name}' успешно добавлен!");
    }

    /**
     * Show author data for editing (AJAX).
     */
    public function edit(Author $author): JsonResponse
    {
        return response()->json($author);
    }

    /**
     * Update the specified author.
     */
    public function update(AuthorRequest $request, Author $author): RedirectResponse
    {
        $dto = AuthorDTO::fromRequest($request);
        $author = $this->authorService->update($author, $dto);

        return redirect()
            ->route('authors.index')
            ->with('success', "Автор '{$author->full_name}' успешно обновлён!");
    }

    /**
     * Remove the specified author.
     * Checks if the author has associated books.
     */
    public function destroy(Author $author): RedirectResponse
    {
        try {
            $authorName = $author->full_name;
            $this->authorService->delete($author);

            return redirect()
                ->route('authors.index')
                ->with('success', "Автор '{$authorName}' успешно удалён!");
        } catch (\DomainException $e) {
            return redirect()
                ->route('authors.index')
                ->with('error', "Нельзя удалить автора '{$author->full_name}', так как у него есть книги!");
        }
    }
}
