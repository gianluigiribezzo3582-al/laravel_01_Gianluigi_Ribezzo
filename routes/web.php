<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('home', function () {
    return view('home');
});

Route::get('contatti', function () {
    return view('contatti');
});

Route::get('aboutus', function () {
    return view('aboutus');
});
