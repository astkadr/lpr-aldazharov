<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // В ЛПР № 19 массив будет заменён базой данных.
    // ISBN, объём и даты относятся к учебным экземплярам, а не к проверенным изданиям.
    private function books(): array
    {
        return [
            ['id' => 1, 'code' => 'BOK-001', 'title' => 'Война и мир', 'author' => 'Лев Толстой',
                'isbn' => '9789990000016', 'pages' => 1225, 'published_at' => '2021-03-15', 'is_available' => true],
            ['id' => 2, 'code' => 'BOK-002', 'title' => 'Анна Каренина', 'author' => 'Лев Толстой',
                'isbn' => '9789990000023', 'pages' => 864, 'published_at' => '2022-05-20', 'is_available' => true],
            ['id' => 3, 'code' => 'BOK-003', 'title' => 'Преступление и наказание', 'author' => 'Фёдор Достоевский',
                'isbn' => '9789990000030', 'pages' => 672, 'published_at' => '2020-09-10', 'is_available' => false],
            ['id' => 4, 'code' => 'BOK-004', 'title' => 'Идиот', 'author' => 'Фёдор Достоевский',
                'isbn' => '9789990000047', 'pages' => 640, 'published_at' => '2023-02-12', 'is_available' => true],
            ['id' => 5, 'code' => 'BOK-005', 'title' => 'Слова назидания', 'author' => 'Абай Кунанбаев',
                'isbn' => '9789990000054', 'pages' => 160, 'published_at' => '2024-04-18', 'is_available' => true],
            ['id' => 6, 'code' => 'BOK-006', 'title' => 'Капитанская дочка', 'author' => 'Александр Пушкин',
                'isbn' => '9789990000061', 'pages' => 192, 'published_at' => '2022-11-08', 'is_available' => false],
        ];
    }

    public function index(Request $request)
    {
        return $this->renderCatalog($request);
    }

    private function renderCatalog(Request $request, ?string $author = null)
    {
        $books = collect($this->books());

        if ($author !== null) {
            $books = $books->where('author', $author);
        }

        $search = $request->query('q', '');
        $search = is_string($search) ? trim($search) : '';
        if ($search !== '') {
            $books = $books->filter(fn ($book) => mb_stripos($book['title'], $search) !== false);
        }

        $sort = $request->query('sort', 'title');
        if (!in_array($sort, ['title', 'pages', 'published_at'], true)) {
            $sort = 'title';
        }
        $books = $books->sortBy($sort)->values();

        return view('catalog.index', [
            'title' => $author === null ? 'Каталог книг' : "Книги: {$author}",
            'books' => $books,
            'search' => $search,
            'sort' => $sort,
            'author' => $author,
        ]);
    }

    public function show(int $id)
    {
        $book = collect($this->books())->firstWhere('id', $id);
        abort_if(!$book, 404);
        return view('catalog.show', ['title' => $book['title'], 'book' => $book]);
    }

    public function byCode(string $code)
    {
        $book = collect($this->books())->firstWhere('code', $code);
        abort_if(!$book, 404);
        return view('catalog.show', ['title' => $book['title'], 'book' => $book]);
    }

    public function byAuthor(Request $request, ?string $author = null)
    {
        if ($author === null) {
            $authors = collect($this->books())->pluck('author')->unique()->sort()->values();
            return view('catalog.authors', ['title' => 'Авторы', 'authors' => $authors]);
        }

        return $this->renderCatalog($request, $author);
    }

    public function stats()
    {
        $books = collect($this->books());
        return view('catalog.stats', [
            'title' => 'Статистика библиотеки',
            'count' => $books->count(),
            'average' => $books->avg('pages'),
            'minimum' => $books->min('pages'),
            'maximum' => $books->max('pages'),
        ]);
    }
}
