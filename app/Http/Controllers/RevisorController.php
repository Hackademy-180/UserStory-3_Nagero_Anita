<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use App\Mail\BecomeRevisor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;

class RevisorController extends Controller
{
    // Dashboard revisore: mostra il primo articolo da revisionare
    public function index()
    {
        $article_to_check = Article::where('is_accepted', null)->first();
        return view('revisor.index', compact('article_to_check'));
    }

    // Mostra un singolo articolo
    public function show(Article $article)
    {
        return view('revisor.revisor', compact('article'));
    }

    // Accetta articolo
    public function accept(Article $article)
    {
        $article->setAccepted(true);
        return redirect()->back()->with('message', 'Articolo accettato!');
    }

    // Rifiuta articolo
    public function reject(Article $article)
    {
        $article->setAccepted(false);
        return redirect()->back()->with('message', 'Articolo rifiutato.');
    }

    // Vista "Lavora con noi"
    public function workWithUs()
    {
        return view('work-with-us');
    }

    // Invia candidatura via mail
    public function becomeRevisor(Request $request)
    {
        $request->validate([
            'message' => 'required|min:10',
        ]);

        Mail::to('admin@presto.it')->send(new BecomeRevisor(Auth::user(), $request->message));

        return redirect()->back()->with('message', 'Richiesta inviata correttamente!');
    }

    // Rende un utente revisore tramite comando artisan
    public function makeRevisor(User $user)
    {
        Artisan::call('app:make-user-revisor', ['email' => $user->email]);
        return redirect('/')->with('message', 'Utente reso revisore.');
    }
}
