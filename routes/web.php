<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Minimal login route to satisfy redirects / links when no auth scaffolding is installed
Route::get('/login', function () {
    return redirect('/');
})->name('login');
