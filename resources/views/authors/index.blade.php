@extends('layouts.app')

@section('title', 'Авторы')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Список авторов</h2>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#authorModal" id="createAuthorBtn">
            <i class="fas fa-plus"></i> Добавить автора
        </button>
    </div>

    @if($authors->isEmpty())
        <div class="alert alert-info text-center py-4 my-4">
            <i class="fas fa-user-edit fa-3x mb-3 text-secondary d-block"></i>
            <h4>Пока что на этой странице ничего нет</h4>
            <p class="text-muted mb-0">В библиотеке пока нет авторов.</p>
        </div>
    @else
        <div class="list-group">
            @foreach($authors as $author)
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $author->full_name }}</strong>
                            <span class="badge bg-secondary ms-2">{{ $author->books_count }} шт.</span>
                        </div>
                        <div>
                            <button class="btn btn-sm btn-outline-primary toggle-books" data-id="{{ $author->id }}">
                                <i class="fas fa-chevron-down"></i> Показать книги
                            </button>
                            <button class="btn btn-sm btn-primary edit-author" data-id="{{ $author->id }}" title="Редактировать">
                                <i class="fas fa-edit"></i>
                            </button>
                            @if($author->books_count > 0)
                                <span class="d-inline-block" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top" title="Удалить нельзя: у автора есть книги ({{ $author->books_count }} шт.)">
                                    <button type="button" class="btn btn-sm btn-secondary" disabled style="pointer-events: none;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </span>
                            @else
                                <form action="{{ route('authors.destroy', $author) }}" method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить автора «{{ $author->full_name }}»?')" title="Удалить автора">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div class="books-list mt-2" id="books-{{ $author->id }}" style="display: none;">
                        <ul class="list-group list-group-flush">
                            @foreach($author->books as $book)
                                <li class="list-group-item">{{ $book->title }} ({{ $book->publication_year }})</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $authors->links() }}
        </div>
    @endif

    @include('authors._modal')
@endsection

@push('scripts')
    <script>
        $(function() {
            // Toggle author books list
            $('.toggle-books').on('click', function() {
                const id = $(this).data('id');
                const $list = $('#books-' + id);
                $list.slideToggle();
                const icon = $(this).find('i');
                icon.toggleClass('fa-chevron-down fa-chevron-up');
                $(this).text(icon.hasClass('fa-chevron-up') ? ' Скрыть книги' : ' Показать книги');
                $(this).prepend(icon);
            });

            // Edit author
            $('.edit-author').on('click', function() {
                const id = $(this).data('id');
                const url = '{{ route('authors.edit', ':id') }}'.replace(':id', id);
                $.get(url, function(data) {
                    $('#authorForm').attr('action', '{{ route('authors.update', ':id') }}'.replace(':id', id));
                    if (!$('#authorForm input[name="_method"]').length) {
                        $('#authorForm').append('<input type="hidden" name="_method" value="PUT">');
                    }
                    $('#authorModalLabel').text('Редактировать автора');
                    $('#first_name').val(data.first_name);
                    $('#last_name').val(data.last_name);
                    $('.invalid-feedback').remove();
                    $('.is-invalid').removeClass('is-invalid');
                    $('#authorModal').modal('show');
                });
            });

            // Create author
            $('#createAuthorBtn').on('click', function() {
                $('#authorForm')[0].reset();
                $('#authorForm').attr('action', '{{ route('authors.store') }}');
                $('#authorForm input[name="_method"]').remove();
                $('#authorModalLabel').text('Добавить автора');
                $('.invalid-feedback').remove();
                $('.is-invalid').removeClass('is-invalid');
                $('#authorModal').modal('show');
            });

            @if($errors->any())
                const authorModal = new bootstrap.Modal(document.getElementById('authorModal'));
                authorModal.show();
            @endif
        });
    </script>
@endpush
