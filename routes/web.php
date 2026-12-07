<?php

use Illuminate\Support\Facades\Route;

// React SPA: semua tampilan ditangani oleh resources/js/main.jsx
Route::view('/', 'app');
Route::view('/admin', 'app')->name('admin.dashboard');
