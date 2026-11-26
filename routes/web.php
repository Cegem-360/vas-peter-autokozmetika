<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::view('/munkaink', 'munkaink')->name('munkaink');

// Régi, ékezetes URL: 301 a végleges címre, hogy a már kiosztott linkek ne vesszenek el.
Route::permanentRedirect('/munkáink', '/munkaink');

Route::get('/sitemap.xml', function () {
    return response()
        ->view('sitemap', ['urls' => [
            ['loc' => route('home'), 'priority' => '1.0', 'lastmod' => filemtime(resource_path('views/welcome.blade.php'))],
            ['loc' => route('munkaink'), 'priority' => '0.8', 'lastmod' => filemtime(resource_path('views/munkaink.blade.php'))],
        ]])
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');
