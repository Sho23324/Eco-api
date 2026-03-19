<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/home', function() {
    return view('home');
});

Route::get('/localization', function() {
    return view('localization.index');
});

Route::get('/greeting/{locale}', function (string $locale) {
    if (! in_array($locale, ['en', 'es', 'fr', 'mm'])) {
        abort(400);
    }

    session()->put('locale', $locale);

    return redirect('/localization');
});
