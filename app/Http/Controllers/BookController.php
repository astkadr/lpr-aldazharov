<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['author', 'genres']);

        $search = $request->query('q', '');
        if (is_string($search) && trim($search) !== '') {
            $query->where('title', 'like', '%'.trim($search).'%');
        }
        $authorId = $request->query('author_id');
        if (is_string($authorId) && ctype_digit($authorId)) {
            $query->where('author_id', $authorId);
        }
        $available = $request->query('is_available');
        if (in_array($available, ['0', '1'], true)) {
            $query->where('is_available', $available);
        }

        return view('books.index', [
            'title' => 'Книги',
            'books' => $query->orderBy('title')->orderBy('id')->paginate(4)->withQueryString(),
            'authors' => Author::orderBy('name')->get(),
        ]);
    }

    private function form(Book $book, string $title)
    {
        return view('books.form', [
            'title' => $title,
            'book' => $book,
            'authors' => Author::orderBy('name')->get(),
            'genres' => Genre::orderBy('name')->get(),
            'selectedGenres' => $book->exists ? $book->genres()->pluck('genres.id')->all() : [],
        ]);
    }

    public function create()
    {
        return $this->form(new Book(), 'Новая книга');
    }

    public function store(BookRequest $request)
    {
        $book = DB::transaction(function () use ($request) {
            $book = Book::create($request->safe()->except(['genres']));
            $book->genres()->sync($request->validated('genres') ?? []);
            return $book;
        });

        return redirect()->route('books.index')->with('status', "Добавлено: {$book->title} (id {$book->id})");
    }

    public function edit(Book $book)
    {
        return $this->form($book, 'Редактирование книги');
    }

    public function update(BookRequest $request, Book $book)
    {
        DB::transaction(function () use ($request, $book) {
            $book->update($request->safe()->except(['genres']));
            $book->genres()->sync($request->validated('genres') ?? []);
        });
        return redirect()->route('books.index')->with('status', 'Изменения сохранены.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('status', "Удалено: {$book->title}");
    }
}
