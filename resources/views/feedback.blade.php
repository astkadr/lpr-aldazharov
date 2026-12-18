@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <form method="POST" action="{{ route('feedback.send') }}" class="feedback panel">
        @csrf
        <label for="name">Имя</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="100" placeholder="Ваше имя">
        @error('name') <p class="error">{{ $message }}</p> @enderror
        <label for="message">Сообщение</label>
        <textarea id="message" name="message" rows="5" maxlength="1000" required placeholder="Введите сообщение">{{ old('message') }}</textarea>
        @error('message') <p class="error">{{ $message }}</p> @enderror
        <button type="submit">Отправить</button>
    </form>
@endsection
