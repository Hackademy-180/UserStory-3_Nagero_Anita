<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;





class IsRevisor
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */


    public function handle(Request $request, Closure $next) : Response


    // CICLO PER LA LOGICA, SE UN UTENTE E' REVISORE ALLORA LASCIO IL PASSAGGIO(SE AUTENTIC.)
    {
        if (Auth::user() && Auth::user()->is_revisor) {
            return $next($request);
        }
         return redirect('/')->with('error', 'Non sei autorizzato');
    }
}
