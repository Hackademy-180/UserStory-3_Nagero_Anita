<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    /**
     * Valida e crea un nuovo utente.
     * Viene richiamata automaticamente da Fortify al submit del form di registrazione.
     */
    public function create(array $input): User
    {
        // Validazione dei dati in ingresso dal form register.blade.php
        Validator::make($input, [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],

            // Le 4 regole canoniche della password:

            'password' => [
                'required',
                'confirmed',                
                  // richiede il campo password_confirmation
                Password::min(8)           
                   //  minimo 8 caratteri
                    ->mixedCase()           
                      //  almeno una maiuscola e una minuscola
                    ->numbers()            
                       //  almeno un numero
                    ->symbols(),          
                        //  almeno un carattere speciale
            ],
        ])->validate();

        // Creazione dell'utente nel database
        return User::create([
            'name'     => $input['name'],
            'email'    => $input['email'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
