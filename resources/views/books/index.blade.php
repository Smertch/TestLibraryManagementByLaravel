@extends('layouts.app')

@section('title', 'Книги')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Список книг</h2>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#bookModal" id="createBookBtn">
            <i class="fas fa-plus"></i> Добавить книгу
        </button>
    </div>

    @if($books->isEmpty())
        <div class="alert alert-info text-center py-4 my-4">
            <i class="fas fa-book-open fa-3x mb-3 text-secondary d-block"></i>
            <h4>Пока что на этой странице ничего нет</h4>
            <p class="text-muted mb-0">В библиотеке пока нет книг.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Название</th>
                    <th>Год</th>
                    <th>ISBN</th>
                    <th>Автор</th>
                    <th>Экземпляры</th>
                    <th class="text-end">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($books as $book)
                    <tr>
                        <td>{{ $loop->iteration + ($books->currentPage() - 1) * $books->perPage() }}</td>
                        <td><strong>{{ $book->title }}</strong></td>
                        <td>{{ $book->publication_year }}</td>
                        <td><code>{{ $book->isbn }}</code></td>
                        <td>{{ $book->author->full_name ?? '—' }}</td>
                        <td>
                            <span>{{ $book->copies }} шт.</span>
                            @if(($book->active_loans_count ?? 0) > 0)
                                <span class="badge bg-warning text-dark ms-1" title="Выдано читателям: {{ $book->active_loans_count }} шт.">
                                    <i class="fas fa-hand-holding"></i> {{ $book->active_loans_count }} выд.
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-primary edit-book" data-id="{{ $book->id }}" title="Редактировать">
                                <i class="fas fa-edit"></i>
                            </button>
                            @if(($book->active_loans_count ?? 0) > 0)
                                <span class="d-inline-block" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top" title="Удалить нельзя: книга выдана ({{ $book->active_loans_count }} шт.)">
                                    <button type="button" class="btn btn-sm btn-secondary" disabled style="pointer-events: none;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </span>
                            @else
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить книгу «{{ $book->title }}»?')" title="Удалить книгу">
                                        <i class="fas fa-trash"></i>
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
            {{ $books->links() }}
        </div>
    @endif

    <!-- Modal for create/edit book -->
    @include('books._modal')
@endsection

@push('scripts')
    <script>
        $(function() {
            // When clicking "Add book" — reset form
            $('#createBookBtn').on('click', function() {
                $('#bookForm')[0].reset();
                $('#bookForm').attr('action', '{{ route('books.store') }}');
                $('#bookForm input[name="_method"]').remove();
                $('#bookModalLabel').text('Добавить книгу');
                $('.invalid-feedback').remove();
                $('.is-invalid').removeClass('is-invalid');
                $('#bookModal').modal('show');
            });

            // Editing — load data via AJAX
            $('.edit-book').on('click', function() {
                const id = $(this).data('id');
                const url = '{{ route('books.edit', ':id') }}'.replace(':id', id);

                $.get(url, function(data) {
                    $('#bookForm').attr('action', '{{ route('books.update', ':id') }}'.replace(':id', id));
                    if (!$('#bookForm input[name="_method"]').length) {
                        $('#bookForm').append('<input type="hidden" name="_method" value="PUT">');
                    }
                    $('#bookModalLabel').text('Редактировать книгу');
                    $('#title').val(data.title);
                    $('#publication_year').val(data.publication_year);
                    $('#isbn').val(data.isbn);
                    $('#author_id').val(data.author_id);
                    $('#copies').val(data.copies);
                    $('.invalid-feedback').remove();
                    $('.is-invalid').removeClass('is-invalid');
                    $('#bookModal').modal('show');
                });
            });

            @if($errors->any())
                const bookModal = new bootstrap.Modal(document.getElementById('bookModal'));
                bookModal.show();
            @endif
        });
    </script>
@endpush
