@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <ul class="authors panel">
        @foreach ($authors as $author)
            <li><a href="{{ route('catalog.author', ['author' => $author]) }}">{{ $author }}</a></li>
        @endforeach
    </ul>
@endsection
