<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostARAController;

Route::get('/', function () {
    return view('welcome');
});

// Ruta nueva para el examen
Route::get('/posts', [PostARAController::class, 'index'])->name('posts.index');
