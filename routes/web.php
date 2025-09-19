<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('pages.home'));

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('switch.lang');
