<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// Dashboard Page
Route::get('/dashboard', function () {
    return view('dashboard'); // file: resources/views/dashboard.blade.php
})->name('dashboard');

// Form Page
Route::get('/form', function () {
    return view('form'); // file: resources/views/form.blade.php
})->name('form');

// Table Page
Route::get('/table', function () {
    return view('table'); // file: resources/views/table.blade.php
})->name('table');
