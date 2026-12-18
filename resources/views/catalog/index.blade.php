@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <form method="GET" action="{{ $author === null ? route('catalog.index') : route('catalog.author', ['author' => $author]) }}" class="filters">
        <label>
            Поиск по названию
            <input type="text" name="q" value="{{ $search }}" placeholder="Введите название">
        </label>
        <label>
            Сортировка
            <select name="sort">
                <option value="title" @selected($sort === 'title')>По названию (А–Я)</option>
                <option value="pages" @selected($sort === 'pages')>По количеству страниц</option>
                <option value="published_at" @selected($sort === 'published_at')>По дате издания</option>
            </select>
        </label>
        <button type="submit">Найти</button>
        <a class="secondary" href="{{ route('catalog.index') }}">Сбросить</a>
    </form>
    <p class="muted">Найдено книг: {{ $books->count() }}</p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>№</th><th>Название</th><th>Автор</th><th>Страниц</th><th>Дата издания</th><th>Наличие</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><a href="{{ route('catalog.show', ['id' => $book['id']]) }}">{{ $book['title'] }}</a></td>
                        <td><a href="{{ route('catalog.author', ['author' => $book['author']]) }}">{{ $book['author'] }}</a></td>
                        <td>{{ $book['pages'] }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($book['published_at'])->format('d.m.Y') }}</td>
                        <td>
                            @if ($book['is_available'])
                                <span class="badge available">В наличии</span>
                            @else
                                <span class="badge unavailable">Выдана</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Ничего не найдено.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
