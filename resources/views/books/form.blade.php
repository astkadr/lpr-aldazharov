@extends('layouts.app')

@section('content')
    <a class="back" href="{{ route('books.index') }}">← К списку книг</a>
    <h1>{{ $title }}</h1>
    <form method="POST" action="{{ $book->exists ? route('books.update', $book) : route('books.store') }}" class="feedback panel" novalidate>
        @csrf
        @if ($book->exists) @method('PUT') @endif
        <label for="author_id">Автор</label>
        <select id="author_id" name="author_id">
            <option value="">Выберите автора</option>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id) == $author->id)>{{ $author->name }}</option>
            @endforeach
        </select>
        @error('author_id') <p class="error">{{ $message }}</p> @enderror
        <label for="title">Название</label>
        <input id="title" name="title" value="{{ old('title', $book->title) }}">
        @error('title') <p class="error">{{ $message }}</p> @enderror
        <label for="description">Описание</label>
        <textarea id="description" name="description" rows="3">{{ old('description', $book->description) }}</textarea>
        @error('description') <p class="error">{{ $message }}</p> @enderror
        <label for="isbn">ISBN (13 цифр)</label>
        <input id="isbn" name="isbn" inputmode="numeric" value="{{ old('isbn', $book->isbn) }}">
        @error('isbn') <p class="error">{{ $message }}</p> @enderror
        <label for="pages">Количество страниц</label>
        <input id="pages" type="number" name="pages" value="{{ old('pages', $book->pages) }}">
        @error('pages') <p class="error">{{ $message }}</p> @enderror
        <label for="published_at">Дата издания</label>
        <input id="published_at" type="date" name="published_at" value="{{ old('published_at', $book->published_at?->format('Y-m-d')) }}">
        @error('published_at') <p class="error">{{ $message }}</p> @enderror
        <input type="hidden" name="is_available" value="0">
        <label class="check"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $book->is_available))> В наличии</label>
        @error('is_available') <p class="error">{{ $message }}</p> @enderror
        <fieldset>
            <legend>Жанры</legend>
            <input type="hidden" name="genres_present" value="1">
            @foreach ($genres as $genre)
                <label class="check"><input type="checkbox" name="genres[]" value="{{ $genre->id }}" @checked(in_array($genre->id, (array) old('genres', old('genres_present') ? [] : $selectedGenres)))> {{ $genre->name }}</label>
            @endforeach
        </fieldset>
        @error('genres') <p class="error">{{ $message }}</p> @enderror
        @foreach ($errors->get('genres.*') as $messages)
            @foreach ($messages as $message) <p class="error">{{ $message }}</p> @endforeach
        @endforeach
        <button type="submit">Сохранить</button>
    </form>
@endsection
