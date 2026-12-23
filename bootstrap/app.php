<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, Request $request) {
            $isCsrfMismatch = $e instanceof TokenMismatchException
                || ($e instanceof HttpException && $e->getStatusCode() === 419);

            if (! $isCsrfMismatch || $request->expectsJson()) {
                return null;
            }

            if ($request->hasSession()) {
                $request->session()->regenerateToken();
            }

            if ($request->is('login') || $request->is('logout') || ! Auth::check()) {
                return redirect()->route('login')
                    ->with('error', 'Sesi halaman telah diperbarui atau kedaluwarsa. Silakan masukkan kembali email dan kata sandi Anda.');
            }

            return redirect()->back()
                ->withInput($request->except(['password', '_token']))
                ->with('error', 'Token keamanan formulir telah kedaluwarsa. Silakan coba kirim ulang.');
        });
    })->create();
