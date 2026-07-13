<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\User;



#[Signature('app:make-user-revisor')]
#[Description('Command description')]
class MakeUserRevisor extends Command
{
    // Definisco come chiamare il comando e quale parametro accetta
    protected $signature = 'app:make-user-revisor {email}';
    protected $description = 'Rende un utente revisore';



    
    public function handle()
    {
        // Cerco l'utente per email
        $user = \App\Models\User::where('email', $this->argument('email'))->first();

        if (!$user) {
            $this->error('Utente non trovato');
            return;
        }

        // Lo rendo revisore e salvo
        $user->is_revisor = true;
        $user->save();

        $this->info("L'utente {$user->name} è ora un revisore.");
    }
}
