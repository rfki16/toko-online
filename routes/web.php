<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;

Route::get('/', function () {
    return redirect()->route('produks.index');
});

Route::resource('kategoris', KategoriController::class);
