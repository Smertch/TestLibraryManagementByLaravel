<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, string|array<int, mixed>>
     */
    public function rules(): array
    {
        $book = $this->route('book');
        $bookId = $book instanceof Book ? $book->id : (is_numeric($book) ? (int) $book : null);

        return [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('books')->where(function ($query) {
                    return $query->where('author_id', $this->input('author_id'))
                        ->where('title', (string) $this->input('title'));
                })->ignore($bookId),
            ],
            'publication_year' => 'required|integer|min:1000|max:' . date('Y'),
            'isbn' => [
                'required',
                'string',
                Rule::unique('books', 'isbn')->ignore($bookId),
            ],
            'author_id' => 'required|exists:authors,id',
            'copies' => 'required|integer|min:1',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Название книги обязательно для заполнения',
            'title.unique' => 'Книга с таким названием у этого автора уже существует',
            'publication_year.required' => 'Год публикации обязателен',
            'publication_year.min' => 'Год публикации должен быть не меньше 1000',
            'publication_year.max' => 'Год публикации не может быть больше текущего',
            'isbn.required' => 'ISBN обязателен',
            'isbn.unique' => 'Книга с таким ISBN уже существует',
            'author_id.required' => 'Выберите автора',
            'author_id.exists' => 'Выбранный автор не существует',
            'copies.required' => 'Укажите количество экземпляров',
            'copies.min' => 'Количество экземпляров должно быть не менее 1',
        ];
    }
}
