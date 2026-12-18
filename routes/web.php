<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('books.index'));

Route::prefix('catalog')->name('catalog.')->controller(CatalogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/stats', 'stats')->name('stats');
    Route::get('/author/{author?}', 'byAuthor')->name('author');
    Route::get('/code/{code}', 'byCode')
        ->where('code', '[A-Z]{3}-[0-9]{3}')->name('code');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
});

Route::resource('books', BookController::class)->except(['show']);
Route::resource('authors', AuthorController::class)->only(['index', 'store', 'destroy']);

Route::get('/feedback', [PageController::class, 'feedbackForm'])->name('feedback.form');
Route::post('/feedback', [PageController::class, 'feedbackSend'])->name('feedback.send');

Route::get('/hello/{name?}', function (string $name = 'гость') {
    return view('hello', ['title' => 'Приветствие', 'name' => $name]);
})->where('name', '[\p{L}]+');
