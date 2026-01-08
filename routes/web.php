<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\NotebookController;
use App\Http\Controllers\Crud;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
    Route::get('user', function () { return view('user'); })->name("user");
    Route::get('admin', 'App\Http\Controllers\AdminController@adminPage');

    Route::get('articles', [ArticleController::class,'index']);
    Route::post('articles/store', [ArticleController::class,'store']);
    Route::get('articles/show/{article}', [ArticleController::class,'show']);
    Route::get('articles/edit/{article}', [ArticleController::class,'edit']);
    Route::post('articles/update/{article}', [ArticleController::class,'update']);
    Route::get('articles/delete/{article}', [ArticleController::class,'delete']);
});


Route::get('articles/create', [ArticleController::class,'create']);


Route::get('notebooks', [NotebookController::class, 'index']);
Route::get('notebooks/chart', [NotebookController::class, 'chart']);
Route::get('notebooks/crud', [Crud::class, 'index']);
Route::get('notebooks/crud/create', [Crud::class,'create']);
Route::post('notebooks/crud/store', [Crud::class,'store']);
Route::get('notebooks/crud/show/{article}', [Crud::class,'show']);
Route::get('notebooks/crud/edit/{article}', [Crud::class,'edit']);
Route::post('notebooks/crud/update/{article}', [Crud::class,'update']);
Route::get('notebooks/crud/delete/{article}', [Crud::class,'delete']);

Route::get('exercise1', function () { return view('view1'); });
Route::get('introduction', function () { return view('introduction'); });

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
