<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    $articles = DB::table('articles')->get();
    return view('home', compact("articles"));
})->name('home');

Route::get('/aboutus', function () {
    return view('aboutus');
})->name('aboutus');

Route::get('/contacts', function () {
    return view('contacts');
})->name('contacts');