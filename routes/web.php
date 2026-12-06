<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('student-dashboard');
});

Route::get('/admin', function () {
    return view('student-dashboard');
})->name('admin.dashboard');
