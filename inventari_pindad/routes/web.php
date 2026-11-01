<?php

use Illuminate\Support\Facades\Route;

// Semua path web diarahkan ke Vue (SPA)
Route::view('/{any}', 'app')->where('any', '.*');
