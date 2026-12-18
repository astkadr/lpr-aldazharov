<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BookApiRequest;
use App\Http\Resources\BookResource;
use App\Models\Author;
use App\Models\Book;
use App\Support\ApiFormat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $params = $request->validate([
            'q' => ['sometimes', 'nullable', 'string', 'max:103'],
            'sort' => ['sometimes', 'in:title,-title,pages,-pages,published_at,-published_at'],
            'per_page' => ['sometimes', 'integer', 'between:1,50'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'author_id' => ['sometimes', 'integer', 'exists:authors,id'],
            'is_available' => ['sometimes', 'in:0,1'],
        ], [
            'sort.in' => 'Недопустимое поле сортировки.',
            'per_page.between' => 'Количество на странице — от 1 до 50.',
            'integer' => 'Поле :attribute должно быть целым числом.',
            'author_id.exists' => 'Автор не найден.',
            'page.min' => 'Номер страницы должен быть не менее 1.',
            'is_available.in' => 'Наличие должно быть 0 или 1.',
            'q.string' => 'Поиск должен быть строкой.',
            'q.max' => 'Поиск — не более 103 символов.',
        ]);

        $query = Book::with(['author', 'genres']);
        if ($request->filled('q')) {
            $query->where('title', 'like', '%'.$params['q'].'%');
        }
        if (isset($params['author_id'])) {
            $query->where('author_id', $params['author_id']);
        }
        if (isset($params['is_available'])) {
            $query->where('is_available', $params['is_available']);
        }
        $sort = $params['sort'] ?? 'title';
        $query->orderBy(ltrim($sort, '-'), str_starts_with($sort, '-') ? 'desc' : 'asc')->orderBy('id');
        $books = $query->paginate((int) ($params['per_page'] ?? 4));

        return ApiFormat::success(BookResource::collection($books->getCollection())->resolve($request), 200, [
            'pagination' => [
                'current_page' => $books->currentPage(),
                'last_page' => $books->lastPage(),
                'per_page' => $books->perPage(),
                'total' => $books->total(),
            ],
        ]);
    }

    public function store(BookApiRequest $request)
    {
        $book = DB::transaction(function () use ($request) {
            $book = Book::create($request->safe()->except(['genres']));
            $book->genres()->sync($request->validated('genres', []));
            return $book;
        });

        return ApiFormat::success(new BookResource($book->load(['author', 'genres'])), 201)
            ->header('Location', route('api.books.show', $book));
    }

    public function show(Book $book)
    {
        return ApiFormat::success(new BookResource($book->load(['author', 'genres'])));
    }

    public function update(BookApiRequest $request, Book $book)
    {
        DB::transaction(function () use ($request, $book) {
            $data = $request->safe()->except(['genres']);
            if ($request->isMethod('PUT')) {
                // PUT заменяет запись целиком. Описание и жанры можно очистить.
                $data += ['description' => null];
            }

            $book->update($data);
            if ($request->isMethod('PUT') || $request->has('genres')) {
                $book->genres()->sync($request->validated('genres', []));
            }
        });

        return ApiFormat::success(new BookResource($book->load(['author', 'genres'])));
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return response()->noContent();
    }

    public function stats()
    {
        $authors = Author::withCount('books')->withMax('books', 'pages')->orderBy('name')->get();
        $maximum = Book::max('pages');

        return ApiFormat::success([
            'count' => Book::count(),
            'max_pages' => $maximum === null ? null : (int) $maximum,
            'authors' => $authors->map(fn (Author $author) => [
                'id' => $author->id,
                'name' => $author->name,
                'count' => (int) $author->books_count,
                'max_pages' => $author->books_max_pages === null ? null : (int) $author->books_max_pages,
            ])->all(),
        ]);
    }
}
