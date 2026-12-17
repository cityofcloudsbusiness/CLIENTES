<?php

use App\Http\Middleware\SecurityHeadersMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust reverse proxies from Google Cloud Run Load Balancer & Hostinger LiteSpeed/Cloudflare
        $middleware->trustProxies(at: '*');
        $middleware->web(append: [
            SecurityHeadersMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

// When Laravel lives inside <repo-root>/logtrf-app/ and public assets live at <repo-root>/ (Hostinger & GCP root)
$parentPublicRoot = dirname(__DIR__, 2);
if (file_exists($parentPublicRoot.'/index.php') && ! file_exists(dirname(__DIR__).'/public/index.php')) {
    $app->usePublicPath($parentPublicRoot);
}

return $app;
