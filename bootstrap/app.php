<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [\App\Http\Middleware\PrivacyHeaders::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['content', 'notify_email', 'reply_to_snippet', 'password']);
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->expectsJson() || $request->is('api/*') || $request->is('*/messages*'),
        );

        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            $postLimit = ini_get('post_max_size') ?: '25MB';
            $msg = "The uploaded content exceeds the server upload limit ({$postLimit}).";
            if ($request->expectsJson() || $request->isXmlHttpRequest() || $request->is('*/messages*')) {
                return response()->json([
                    'success' => false,
                    'error'   => $msg,
                    'message' => $msg,
                ], 413);
            }

            return redirect()->route('notes.create')->withErrors([
                'attachment' => $msg,
            ]);
        });

        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            $msg = 'Your session expired or the upload exceeded server limits. Please refresh and try again.';
            if ($request->expectsJson() || $request->isXmlHttpRequest() || $request->is('*/messages*')) {
                return response()->json([
                    'success' => false,
                    'error'   => $msg,
                    'message' => $msg,
                ], 419);
            }

            return redirect()->route('notes.create')->withErrors([
                'attachment' => $msg,
            ]);
        });
    })->create();
