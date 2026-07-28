<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class MakeUserRevisor extends Command
{
    // Sintassi: php artisan make:user-revisor {email}
    protected $signature = 'make:user-revisor {email}';
    protected $description = 'Rende un utente revisore tramite email';

    public function handle()
    {
        $user = User::where('email', $this->argument('email'))->first();
        if (!$user) {
            $this->error('Utente non trovato!');
            return;
        }
        $user->is_revisor = true;
        $user->save();
        $this->info("L'utente {$user->name} è ora un revisore.");
    }
}
