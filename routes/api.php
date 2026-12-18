<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Models\Author;
use App\Support\ApiFormat;
use Illuminate\Support\Facades\Route;

Route::get('/ping', fn () => ApiFormat::success([
    'message' => 'pong',
    'time' => now()->toIso8601String(),
]));

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::get('/authors', fn () => ApiFormat::success(Author::orderBy('id')->get(['id', 'name', 'country'])));

Route::name('api.')->group(function () {
    Route::get('/books-stats', [BookController::class, 'stats'])->name('books.stats');
    Route::apiResource('books', BookController::class)->only(['index', 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('books', BookController::class)->only(['store', 'update', 'destroy']);
    });
});
