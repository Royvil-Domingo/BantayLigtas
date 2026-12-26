<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');

if (app()->environment('local')) {
    Route::view('/dev/components', 'dev.components')->name('dev.components');
}