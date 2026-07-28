
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RevisorController;




// ROTTE PER LA REGISTRAZIONE
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');



// ROTTE PUBBLICHE
Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
Route::get('/articoli', [PublicController::class, 'index'])->name('article.index');
Route::get('/articolo/dettaglio/{article}', [PublicController::class, 'show'])->name('article.show');
Route::get('/categoria/{category}', [PublicController::class, 'category'])->name('article.category');
// ROTTE AUTH
Route::middleware(['auth'])->group(function () {
    
    // Inserimento Annuncio (Punta alla tua cartella articles)
    Route::get('/nuovo-articolo', function () {
        return view('articles.create');
    })->name('article.create');

    // Lavora con noi
    Route::get('/lavora-con-noi', [RevisorController::class, 'becomeRevisor'])->name('become.revisor');
    Route::post('/lavora-con-noi/invio', [RevisorController::class, 'sendRevisorEmail'])->name('revisor.send_email');

    // REVISORE
    // Rotta per rendere un utente revisore dal link della mail
Route::get('/rendi/revisore/{user}', [RevisorController::class, 'makeRevisor'])->name('make.revisor');

    Route::middleware(['isRevisor'])->group(function () {
        Route::get('/revisore/dashboard', [RevisorController::class, 'index'])->name('revisor.index');
        Route::patch('/revisore/accetta/{article}', [RevisorController::class, 'acceptArticle'])->name('revisor.accept_article');
        Route::patch('/revisore/rifiuta/{article}', [RevisorController::class, 'rejectArticle'])->name('revisor.reject_article');
    });
});
