<?php
// Classi esterne che importo nel file
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    /**
     * Run the migrations.Funzioni(Medoti up-down)
     */
    public function up(): void
    {
        // nel metodo schema sto chiamando un metodo statico della classe Schema, metodo permetterà la modifica di un a tabella; 'users'
        Schema::table('users', function (Blueprint $table) {
            // Di base nessuno è revisore
            // Metodi dell'oggetto_:concateno tipo boolean in gioco, 
            $table->boolean('is_revisor')->default(false);
        });
    }

    /**
     * Reverse the migrations.Annullo la migrazione per cui se voglio cancellarla; ho la possibilità tramite comando artisan CLI di rollback
     */
    public function down(): void
    {
        //passo al metodo il parametro user, identifica nome tabella del DB su cui lavorare

    // Classe- oggetto al quale posso aggiungere colonne
        Schema::table('users', function (Blueprint $table) {
            //cancatenamento:_per invio oggetto
            $table->dropColumn('is_revisor');
        });
    }
};
