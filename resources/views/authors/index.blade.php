@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <form method="POST" action="{{ route('authors.store') }}" class="filters" novalidate>
        @csrf
        <label>Имя автора<input name="name" value="{{ old('name') }}">@error('name') <span class="error">{{ $message }}</span> @enderror</label>
        <label>Страна<input name="country" value="{{ old('country') }}">@error('country') <span class="error">{{ $message }}</span> @enderror</label>
        <button>Добавить автора</button>
    </form>
    <div class="table-wrap spaced">
        <table>
            <thead><tr><th>ID</th><th>Автор</th><th>Страна</th><th>Книг</th><th>Действие</th></tr></thead>
            <tbody>
                @forelse ($authors as $author)
                    <tr>
                        <td>{{ $author->id }}</td>
                        <td><a href="{{ route('books.index', ['author_id' => $author->id]) }}">{{ $author->name }}</a></td>
                        <td>{{ $author->country }}</td>
                        <td>{{ $author->books_count }}</td>
                        <td>
                            <form method="POST" action="{{ route('authors.destroy', $author) }}" onsubmit="return confirm('Удалить автора? Вместе с ним будет удалено книг: {{ $author->books_count }}. Продолжить?')">
                                @csrf
                                @method('DELETE')
                                <button class="danger small">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Авторов нет.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
