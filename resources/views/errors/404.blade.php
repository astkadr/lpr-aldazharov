@extends('layouts.app', ['title' => 'Страница не найдена'])

@section('content')
    <h1>404 — Страница не найдена</h1>
    <p>Запрошенный путь: <code>/{{ request()->path() }}</code></p>
    <a href="{{ route('catalog.index') }}">Вернуться в каталог</a>
@endsection
