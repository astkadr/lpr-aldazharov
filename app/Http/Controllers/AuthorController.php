<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        return view('authors.index', [
            'title' => 'Авторы',
            'authors' => Author::withCount('books')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:authors,name'],
            'country' => ['required', 'string', 'max:60'],
        ], [
            'required' => 'Поле обязательно.',
            'string' => 'Введите текст.',
            'max' => 'Допустимо не более :max символов.',
            'name.unique' => 'Этот автор уже существует.',
        ]);

        Author::create($data);
        return redirect()->route('authors.index')->with('status', 'Автор добавлен.');
    }

    public function destroy(Author $author)
    {
        $count = $author->books()->count();
        $name = $author->name;
        $author->delete();
        return redirect()->route('authors.index')->with('status', "Удалён автор: {$name}. Удалено книг: {$count}.");
    }
}
