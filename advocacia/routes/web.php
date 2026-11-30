<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/sitemap.xml', function () {
    $url = e(url('/'));

    return response(
        '<?xml version="1.0" encoding="UTF-8"?>'.
        '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.
        '<url><loc>'.$url.'</loc><changefreq>monthly</changefreq><priority>1.0</priority></url>'.
        '</urlset>',
        200,
        ['Content-Type' => 'application/xml; charset=UTF-8'],
    );
});
