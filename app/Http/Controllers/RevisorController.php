<?php

namespace App\Http\Controllers;

use App\Models\Revisor;
use Illuminate\Http\Request;


use App\Models\Article;
// SERVE QUESTO CONTROLLER UTILE PER CONTROLLARE DASHBOARD REVISORI E MIDDLEWARE A PROTEGGERE SENSIBILI ROTTE, PERMETTONO ACCESSO SOLO UTENTI AUTENTICATI


class RevisorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $article_to_check = Article::where('is_accepted', null)->first();
        return view('revisor.index', compact('article_to_check'));
    }







    // bottoni e funzioni

    public function accept(Article $article)
    {



        // metodo custom nel modello article
        $article->setAccepted(true);
        return redirect()->back()->with('message', 'Articolo Accettato!');
    }

    public function reject(Article $article)
    {
        $article->setAccepted(false);
        return redirect()->back()->with('message', 'Articolo rifiutato.');
    }





    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Revisor $revisor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Revisor $revisor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Revisor $revisor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Revisor $revisor)
    {
        //
    }


















}
