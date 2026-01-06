<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

use App\Http\Controllers\ArticleController;

Route::get('articles', [ArticleController::class,'index']);
Route::get('articles/create', [ArticleController::class,'create']);
Route::post('articles/store', [ArticleController::class,'store']);
Route::get('articles/show/{article}', [ArticleController::class,'show']);
Route::get('articles/edit/{article}', [ArticleController::class,'edit']);
Route::post('articles/update/{article}', [ArticleController::class,'update']);
Route::get('articles/delete/{article}', [ArticleController::class,'delete']);

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
