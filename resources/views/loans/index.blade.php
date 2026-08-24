@extends('layouts.app')

@section('title', 'Выдачи книг')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Выдачи книг</h2>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#loanModal">
            <i class="fas fa-hand-holding"></i> Выдать книгу
        </button>
    </div>

    <!-- Filter form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('loans.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="reader_name" class="form-control" placeholder="Имя читателя" value="{{ request('reader_name') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="book_title" class="form-control" placeholder="Название книги" value="{{ request('book_title') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="loan_date" class="form-control" value="{{ request('loan_date') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Все статусы</option>
                            @foreach(\App\Enums\LoanStatus::cases() as $statusCase)
                                <option value="{{ $statusCase->value }}" {{ request('status') == (string)$statusCase->value ? 'selected' : '' }}>{{ $statusCase->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Фильтровать</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($loans->isEmpty())
        <div class="alert alert-info text-center py-4 my-4">
            <i class="fas fa-hand-holding fa-3x mb-3 text-secondary d-block"></i>
            <h4>Пока что на этой странице ничего нет</h4>
            <p class="text-muted mb-0">В библиотеке пока нет выдач книг.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Книга</th>
                    <th>Читатель</th>
                    <th>Дата выдачи</th>
                    <th>Дата возврата</th>
                    <th>Статус</th>
                    <th class="text-end">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($loans as $loan)
                    <tr>
                        <td>{{ $loop->iteration + ($loans->currentPage() - 1) * $loans->perPage() }}</td>
                        <td>{{ $loan->book->title ?? '—' }}</td>
                        <td>{{ $loan->reader_name }}</td>
                        <td>{{ $loan->loan_date->format('d.m.Y') }}</td>
                        <td>{{ $loan->due_date->format('d.m.Y') }}</td>
                        <td>
                            <span class="badge {{ $loan->status->badgeClass() }}">{{ $loan->status->label() }}</span>
                        </td>
                        <td class="text-end">
                            @if($loan->status !== \App\Enums\LoanStatus::RETURNED)
                                <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline return-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('Подтвердите возврат книги')">
                                        <i class="fas fa-undo"></i> Вернуть
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $loans->appends(request()->query())->links() }}
        </div>
    @endif

    @include('loans._modal')
@endsection

@push('scripts')
    <script>
        $(function() {
            // When modal opens — load list of books with available copies
            $('#loanModal').on('show.bs.modal', function() {
                $.get('{{ route('loans.available-books') }}', function(data) {
                    const $select = $('#book_id');
                    $select.empty().append('<option value="">Выберите книгу</option>');
                    data.forEach(book => {
                        $select.append(`<option value="${book.id}">${book.title} (доступно: ${book.available_copies})</option>`);
                    });
                });
            });

            @if($errors->any())
                const loanModal = new bootstrap.Modal(document.getElementById('loanModal'));
                loanModal.show();
            @endif
        });
    </script>
@endpush
