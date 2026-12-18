<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LogApiRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->is('api', 'api/*')) {
            return $next($request);
        }

        $start = microtime(true);
        try {
            $response = $next($request);
        } catch (Throwable $e) {
            $handler = app(ExceptionHandler::class);
            $handler->report($e);
            $response = $handler->render($request, $e);
        }

        $response->headers->set('X-Student', config('lab.slug'));
        $response->headers->set('X-Lesson', config('lab.code'));

        try {
            DB::table('api_logs')->insert([
                'method' => $request->method(),
                'path' => $request->path(),
                'status_code' => $response->getStatusCode(),
                'duration_ms' => (int) round((microtime(true) - $start) * 1000),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Throwable $e) {
            // Например, БД недоступна или миграции ещё не выполнены.
            // Не подменяем исходный HTTP-ответ ошибкой журнала.
            report($e);
        }

        return $response;
    }
}
