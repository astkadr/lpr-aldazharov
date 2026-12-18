<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Библиотека' }} — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        <nav class="container nav">
            <a class="brand" href="{{ route('books.index') }}">Библиотека</a>
            <div class="nav-links">
                <a href="{{ route('catalog.index') }}" @class(['active' => request()->routeIs('catalog.index', 'catalog.show', 'catalog.code')])>Каталог</a>
                <a href="{{ route('books.index') }}" @class(['active' => request()->routeIs('books.*')])>Управление книгами</a>
                <a href="{{ route('authors.index') }}" @class(['active' => request()->routeIs('authors.*')])>Авторы</a>
                <a href="{{ route('catalog.stats') }}" @class(['active' => request()->routeIs('catalog.stats')])>Статистика</a>
                <a href="{{ route('feedback.form') }}" @class(['active' => request()->routeIs('feedback.*')])>Обратная связь</a>
            </div>
        </nav>
    </header>
    <main class="container">
        @if (session('status'))
            <div class="alert" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
    <footer>
        <div class="container footer">
            <span>{{ config('lab.student') }} · {{ config('lab.group') }} · N = {{ config('lab.number') }}</span>
            <span>Код занятия: <strong>{{ config('lab.code') }}</strong></span>
            <time>{{ now()->format('d.m.Y H:i:s') }}</time>
        </div>
    </footer>
</body>
</html>
