@extends('layouts.app')

@section('content')
    <div class="heading">
        <h1>{{ $title }}</h1>
        <a class="button" href="{{ route('books.create') }}">+ Добавить книгу</a>
    </div>
    <form method="GET" action="{{ route('books.index') }}" class="filters">
        <label>Название
            <input name="q" value="{{ is_string(request('q')) ? request('q') : '' }}" placeholder="Поиск по названию">
        </label>
        <label>Автор
            <select name="author_id">
                <option value="">Все авторы</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}" @selected(request('author_id') == $author->id)>{{ $author->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Наличие
            <select name="is_available">
                <option value="">Все книги</option>
                <option value="1" @selected(request('is_available') === '1')>В наличии</option>
                <option value="0" @selected(request('is_available') === '0')>Выдана</option>
            </select>
        </label>
        <button>Найти</button>
        <a class="secondary" href="{{ route('books.index') }}">Сбросить</a>
    </form>
    <p class="muted">Всего: {{ $books->total() }} · 4 книги на страницу · по названию А–Я</p>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Название / ISBN</th><th>Автор</th><th>Страниц</th><th>Дата</th><th>Наличие</th><th>Действия</th></tr></thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>
                            <a href="{{ route('catalog.show', $book->id) }}">{{ $book->title }}</a>
                            <small class="muted block">{{ $book->isbn }}</small>
                            <small class="muted block">{{ $book->genres->pluck('name')->implode(', ') }}</small>
                        </td>
                        <td>{{ $book->author->name }}</td>
                        <td>{{ $book->pages }}</td>
                        <td>{{ $book->published_at->format('d.m.Y') }}</td>
                        <td><span @class(['badge', 'available' => $book->is_available, 'unavailable' => !$book->is_available])>{{ $book->is_available ? 'В наличии' : 'Выдана' }}</span></td>
                        <td><div class="actions">
                            <a href="{{ route('books.edit', $book) }}">Изменить</a>
                            <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Удалить эту книгу?')">
                                @csrf
                                @method('DELETE')
                                <button class="danger small" type="submit">Удалить</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="7">Ничего не найдено.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $books->links() }}
@endsection
