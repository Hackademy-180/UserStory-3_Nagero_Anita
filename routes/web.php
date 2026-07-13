<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RevisorController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', [PublicController::class, 'home'])->name('home');

// Articoli
Route::get('/articles', [ArticleController::class, 'index'])->name('article.index');
Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
Route::post('/article', [ArticleController::class, 'store'])->name('article.store');
Route::get('/article/category/{category}', [ArticleController::class, 'byCategory'])->name('article.byCategory');
Route::get('/article/{article}', [ArticleController::class, 'show'])->name('article.show');

// Categorie
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('category.show');

// Lavora con noi
Route::get('/work-with-us', [RevisorController::class, 'workWithUs'])->name('work-with-us');
Route::post('/work-with-us', [RevisorController::class, 'becomeRevisor'])->middleware('auth')->name('become.revisor');

// Dashboard revisore — middleware isRevisor (non role:revisor)
Route::get('/revisor', [RevisorController::class, 'index'])->middleware(['auth', 'isRevisor'])->name('revisor.index');
Route::get('/revisor/{article}', [RevisorController::class, 'show'])->middleware(['auth', 'isRevisor'])->name('revisor.show');
Route::patch('/revisor/accept/{article}', [RevisorController::class, 'accept'])->name('revisor.accept');
Route::patch('/revisor/reject/{article}', [RevisorController::class, 'reject'])->name('revisor.reject');
Route::get('/make/revisor/{user}', [RevisorController::class, 'makeRevisor'])->name('make.revisor');

// Auth Fortify (login, register, logout)
//require __DIR__ . '/auth.php';
