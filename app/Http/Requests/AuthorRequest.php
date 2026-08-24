<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Author;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AuthorRequest extends FormRequest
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
        $author = $this->route('author');
        $authorId = $author instanceof Author ? $author->id : (is_numeric($author) ? (int) $author : null);

        return [
            'first_name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[\p{L}\s\-]+$/u',
            ],
            'last_name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[\p{L}\s\-]+$/u',
                Rule::unique('authors')->where(function ($query) {
                    return $query->where('first_name', (string) $this->input('first_name'))
                        ->where('last_name', (string) $this->input('last_name'));
                })->ignore($authorId),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'Имя автора обязательно',
            'last_name.required' => 'Фамилия автора обязательна',
            'first_name.regex' => 'Имя может содержать только буквы, пробелы и дефисы',
            'last_name.regex' => 'Фамилия может содержать только буквы, пробелы и дефисы',
            'last_name.unique' => 'Автор с таким именем и фамилией уже существует',
        ];
    }
}
