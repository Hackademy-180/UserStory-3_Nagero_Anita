<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;



// NULL-TRUE-FALSE  3 VALORI 
// [IDEA per il campo is-accepted, ]


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            //AGGIUNGO COLONNA DOPO USER_ID DEL VALORE BOOLEANO CHE E' COLELGATOSI, E POTREBBE ESSERE ANCHE NULLO 
            //nullable() perché all'inizio l'articolo è in attesa di giudizio
            $table->boolean('is_accepted')->nullable()->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
// DEFINISCO LA STRUTTURA DELLA MIGRAZIONE - Rimozione colonna esistente dal db
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('is_accepted');
        });
    }
};
