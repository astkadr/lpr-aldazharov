@extends('layouts.app')

@section('content')
    <a class="back" href="{{ route('catalog.index') }}">← К каталогу</a>
    <h1>{{ $book['title'] }}</h1>
    <dl class="details panel">
        <dt>ID</dt><dd>{{ $book['id'] }}</dd>
        <dt>Код</dt><dd><a href="{{ route('catalog.code', ['code' => $book['code']]) }}">{{ $book['code'] }}</a></dd>
        <dt>Название</dt><dd>{{ $book['title'] }}</dd>
        <dt>Автор</dt><dd><a href="{{ route('catalog.author', ['author' => $book['author']]) }}">{{ $book['author'] }}</a></dd>
        <dt>Описание</dt><dd>{{ $book['description'] ?? '—' }}</dd>
        <dt>ISBN</dt><dd>{{ $book['isbn'] }}</dd>
        <dt>Количество страниц</dt><dd>{{ $book['pages'] }}</dd>
        <dt>Дата издания</dt><dd>{{ \Illuminate\Support\Carbon::parse($book['published_at'])->format('d.m.Y') }}</dd>
        <dt>Наличие</dt>
        <dd>
            @if ($book['is_available'])
                <span class="badge available">В наличии</span>
            @else
                <span class="badge unavailable">Выдана</span>
            @endif
        </dd>
    </dl>
@endsection
