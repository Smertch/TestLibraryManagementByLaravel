@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-4">Добро пожаловать в библиотеку</h1>
        <p class="lead">Управляйте книгами, авторами и выдачами</p>
        <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg mt-3">Перейти к книгам</a>
    </div>
@endsection
