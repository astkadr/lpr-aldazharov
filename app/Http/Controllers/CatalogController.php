<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function displayBook(Book $book): array
    {
        return [
            'id' => $book->id,
            'code' => sprintf('BOK-%03d', $book->id),
            'title' => $book->title,
            'author' => $book->author->name,
            'isbn' => $book->isbn,
            'pages' => $book->pages,
            'published_at' => $book->published_at->format('Y-m-d'),
            'is_available' => $book->is_available,
            'description' => $book->description,
        ];
    }

    public function index(Request $request)
    {
        return $this->renderCatalog($request);
    }

    private function renderCatalog(Request $request, ?string $author = null)
    {
        $query = Book::with('author');
        if ($author !== null) {
            $query->whereHas('author', fn ($q) => $q->where('name', $author));
        }

        $search = $request->query('q', '');
        $search = is_string($search) ? trim($search) : '';
        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%");
        }

        $sort = $request->query('sort', 'title');
        if (!in_array($sort, ['title', 'pages', 'published_at'], true)) {
            $sort = 'title';
        }

        return view('catalog.index', [
            'title' => $author === null ? 'Каталог книг' : "Книги: {$author}",
            'books' => $query->orderBy($sort)->get()->map(fn (Book $book) => $this->displayBook($book)),
            'search' => $search,
            'sort' => $sort,
            'author' => $author,
        ]);
    }

    public function show(int $id)
    {
        $book = $this->displayBook(Book::with('author')->findOrFail($id));
        return view('catalog.show', ['title' => $book['title'], 'book' => $book]);
    }

    public function byCode(string $code)
    {
        abort_unless(str_starts_with($code, 'BOK-'), 404);
        return $this->show((int) substr($code, 4));
    }

    public function byAuthor(Request $request, ?string $author = null)
    {
        if ($author === null) {
            $authors = Author::orderBy('name')->pluck('name');
            return view('catalog.authors', ['title' => 'Авторы', 'authors' => $authors]);
        }
        return $this->renderCatalog($request, $author);
    }

    public function stats()
    {
        return view('catalog.stats', [
            'title' => 'Статистика библиотеки',
            'count' => Book::count(),
            'average' => Book::avg('pages') ?? 0,
            'minimum' => Book::min('pages') ?? 0,
            'maximum' => Book::max('pages') ?? 0,
        ]);
    }
}
