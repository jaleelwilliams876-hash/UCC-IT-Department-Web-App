<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/directory', 'directory');
Route::view('/courses', 'courses');
Route::view('/admissions', 'admissions');
Route::view('/social', 'social');