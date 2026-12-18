<?php

use App\Http\Middleware\LogApiRequest;
use App\Support\ApiFormat;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Глобальная регистрация с проверкой api/* внутри класса нужна,
        // чтобы журналировать также 404/405 без совпавшего маршрута.
        $middleware->prepend(LogApiRequest::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn (Request $request, Throwable $e) =>
            $request->is('api', 'api/*') || $request->expectsJson()
        );

        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api', 'api/*')) {
                return ApiFormat::error('Ошибка валидации', 422, $e->errors());
            }
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api', 'api/*')) {
                return ApiFormat::error('Требуется токен авторизации', 401)
                    ->header('WWW-Authenticate', 'Bearer');
            }
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if ($request->is('api', 'api/*')) {
                $status = $e->getStatusCode();
                $message = match ($status) {
                    403 => 'Доступ запрещён',
                    404 => 'Ресурс не найден',
                    405 => 'Метод не поддерживается для этого адреса',
                    429 => 'Слишком много запросов',
                    default => 'Ошибка HTTP',
                };

                return ApiFormat::error($message, $status)->withHeaders($e->getHeaders());
            }
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->is('api', 'api/*')) {
                return ApiFormat::error('Внутренняя ошибка сервера', 500);
            }
        });
    })->create();
