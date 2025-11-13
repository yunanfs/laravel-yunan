<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/user/{id}', [HomeController::class, 'show'])->name('user.show');


//name digunakan untuk memberi nama pada route agar lebih mudah diakses
//membuat alamat baru untuk fitur
Route::get('/fitur', function () {
    return view('feature');
})->name('feature');
