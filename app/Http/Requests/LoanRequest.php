<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class LoanRequest extends FormRequest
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
        return [
            'book_id' => 'required|exists:books,id',
            'reader_name' => 'required|string|min:3|max:255',
            'due_date' => 'required|date|after:today',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'book_id.required' => 'Выберите книгу',
            'book_id.exists' => 'Выбранная книга не существует',
            'reader_name.required' => 'Укажите имя читателя',
            'reader_name.min' => 'Имя читателя должно содержать не менее 3 символов',
            'due_date.required' => 'Укажите дату возврата',
            'due_date.after' => 'Дата возврата уже просрочена',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // If due date is not specified, default to 14 days from now
        if (empty($this->due_date)) {
            $this->merge([
                'due_date' => Carbon::now()->addDays(14)->format('Y-m-d'),
            ]);
        }
    }
}
