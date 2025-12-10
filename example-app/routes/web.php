<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homepage');
});

Route::get('/', function () {
    return view('aboutpage');
});

Route::get('/', function () {
    return view('contactpage');
});
