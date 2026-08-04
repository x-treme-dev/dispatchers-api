<?php

use App\Exceptions\AlreadyAuthenticatedException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Http\Request;
use App\Http\Middleware\CheckRole; // Не забудьте импортировать!

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
   

    // ОДИН ВЫЗОВ withMiddleware
    ->withMiddleware(function (Middleware $middleware) {
        // Регистрация middleware для API группы (Sanctum)
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);
        
        // Регистрация алиасов для route middleware
        $middleware->alias([
            'role' => CheckRole::class,
            //'auth' => \App\Http\Middleware\Authenticate::class,
        ]);
        
        // Группы middleware (если нужно)
        $middleware->group('admin', [
            'auth:sanctum',
            'role:admin',
        ]);
        
        // Для stateful API (из вашего второго вызова)
        $middleware->statefulApi();
        
        // Отключение CSRF для API (опционально)
        $middleware->validateCsrfTokens(except: [
            'api/*'
        ]);
        
        // Редирект для авторизованных пользователей
        $middleware->redirectUsersTo(function (Request $request) {
            if ($request->expectsJson()) {
                throw new AlreadyAuthenticatedException();
            }
            return '/';
        });
    })
    // ОДИН ВЫЗОВ withExceptions
    ->withExceptions(function (Exceptions $exceptions) {
        // Обработка 404 для API
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Page not found.'
                ], 404);
            }
        });
        
        // Можно добавить другие обработчики исключений
        // $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, Request $request) {
        //     if ($request->is('api/*')) {
        //         return response()->json(['message' => 'Unauthenticated'], 401);
        //     }
        // });
    })
    ->create();