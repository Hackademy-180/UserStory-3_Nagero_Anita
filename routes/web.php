<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\RevisorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/article/show/{article}', [ArticleController::class, 'show'])->name('article.show');


// Filtro 
Route::get('/revisor/index', [RevisorController::class, 'index'])
    ->middleware('isRevisor')
    ->name('revisor.index');

// Uso PATCH perché sto modificando solo un pezzettino della risorsa (is_accepted)
Route::patch('/revisor/accept/{article}', [RevisorController::class, 'accept'])->name('revisor.accept');
Route::patch('/revisor/reject/{article}', [RevisorController::class, 'reject'])->name('revisor.reject');