<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});




// Uso PATCH perché sto modificando solo un pezzettino della risorsa (is_accepted)
Route::patch('/revisor/accept/{article}', [RevisorController::class, 'accept'])->name('revisor.accept');
Route::patch('/revisor/reject/{article}', [RevisorController::class, 'reject'])->name('revisor.reject');