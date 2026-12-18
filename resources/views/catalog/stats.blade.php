@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <div class="stats">
        <div class="panel"><span>Количество книг</span><strong>{{ $count }}</strong></div>
        <div class="panel"><span>Среднее число страниц</span><strong>{{ number_format($average, 2, ',', ' ') }}</strong></div>
        <div class="panel"><span>Минимум страниц</span><strong>{{ $minimum }}</strong></div>
        <div class="panel"><span>Максимум страниц</span><strong>{{ $maximum }}</strong></div>
    </div>
@endsection
