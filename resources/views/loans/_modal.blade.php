<div class="modal fade" id="loanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Выдать книгу</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('loans.store') }}">
                @csrf
                <div class="modal-body">
                    @if($errors->any())
                        <div class="alert alert-danger mb-3">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label for="book_id" class="form-label">Книга *</label>
                        <select class="form-select @error('book_id') is-invalid @enderror" id="book_id" name="book_id" required>
                            <option value="">Выберите книгу</option>
                            @foreach($availableBooks ?? [] as $book)
                                <option value="{{ is_array($book) ? $book['id'] : $book->id }}" {{ old('book_id') == (is_array($book) ? $book['id'] : $book->id) ? 'selected' : '' }}>
                                    {{ is_array($book) ? $book['title'] : $book->title }} (доступно: {{ is_array($book) ? $book['available_copies'] : $book->available_copies }})
                                </option>
                            @endforeach
                        </select>
                        @error('book_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="reader_name" class="form-label">Имя читателя *</label>
                        <input type="text" class="form-control @error('reader_name') is-invalid @enderror" id="reader_name" name="reader_name" value="{{ old('reader_name') }}" minlength="3" required>
                        @error('reader_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="due_date" class="form-label">Дата возврата *</label>
                        <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}" min="{{ now()->addDay()->format('Y-m-d') }}" required>
                        @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-primary">Выдать</button>
                </div>
            </form>
        </div>
    </div>
</div>
