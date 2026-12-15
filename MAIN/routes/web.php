<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()
        ->view('welcome')
        ->header('Cache-Control', 'public, max-age=300, stale-while-revalidate=86400');
});

Route::get('/sitemap.xml', function () {
    $appUrl = config('app.url');
    $baseUrl = rtrim(($appUrl && $appUrl !== 'http://localhost') ? $appUrl : url('/'), '/');
    $lastmod = now()->toAtomString();

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n"
        . "    <url>\n"
        . '        <loc>' . e($baseUrl . '/') . "</loc>\n"
        . '        <lastmod>' . e($lastmod) . "</lastmod>\n"
        . "        <changefreq>weekly</changefreq>\n"
        . "        <priority>1.0</priority>\n"
        . "    </url>\n"
        . '</urlset>';

    return response($xml, 200)
        ->header('Content-Type', 'application/xml; charset=UTF-8')
        ->header('Cache-Control', 'public, max-age=3600');
});
