<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuTamuController;

Route::get('/', function () {
    return redirect('/buku_tamu');
});

Route::resource('buku_tamu', BukuTamuController::class);
