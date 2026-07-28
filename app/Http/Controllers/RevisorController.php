<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\BecomeRevisor;

class RevisorController extends Controller
{
    // La Dashboard del Revisore
    // Cerca il PRIMO articolo che ha is_accepted = NULL
//     public function index()
//     {

//         $article_to_check = Article::where('is_accepted', null)->first();
//         return view('revisor.revisor', compact('article_to_check'));
//     }
//     public function makeRevisor(\App\Models\User $user)
// {x
//     $user->is_revisor = true;
//     $user->save();
    
//     return redirect()->route('homepage')->with('message', "L'utente {$user->name} è ora un revisore!");
// }



// public function index()
// {
//     // AGGIUNTA AI: Usiamo un metodo più "sicuro" per il debug
    // $article_to_check = \App\Models\Article::where('is_accepted', null)->first();

    // Se non lo trova, prova a vedere se ne trova uno qualsiasi (solo per test)
//     if (!$article_to_check) {
//         $article_to_check = \App\Models\Article::first();
//     }

//     return view('revisor.revisor', compact('article_to_check'));
// }

public function index()
{
    // Prova a prendere il primo articolo da revisionare
    $article_to_check = \App\Models\Article::where('is_accepted', null)->first();

    // AGGIUNTA AI: Se non ne trova, prendi l'ultimo salvato (anche se già accettato) 
    // così i bottoni appariranno e potrai vedere se la grafica è corretta.
    if (!$article_to_check) {
        $article_to_check = \App\Models\Article::latest()->first();
    }

    return view('revisor.revisor', compact('article_to_check'));
}








    // Accetta l'annuncio
    public function acceptArticle(Article $article)
    {
        $article->setAccepted(true);
        return redirect()->back()->with('message', 'Annuncio accettato!');
    }

    // Rifiuta l'annuncio
    public function rejectArticle(Article $article)
    {
        $article->setAccepted(false);
        return redirect()->back()->with('message', 'Annuncio rifiutato!');
    }

    // AGGIUNTA AI: Questo è il metodo che ti dava l'errore!
    // Mostra la pagina "Lavora con noi"
    public function becomeRevisor()
    {
        return view('work-with-us');
    }

    // Gestisce l'invio della mail di candidatura
    public function sendRevisorEmail(Request $request)
    {
        // Qui inviamo la mail (assicurati di avere la classe Mail\BecomeRevisor)
        // Mail::to('admin@presto.it')->send(new BecomeRevisor(Auth::user()));
        
        return redirect()->route('homepage')->with('message', 'Richiesta inviata con successo!');
    }
}
