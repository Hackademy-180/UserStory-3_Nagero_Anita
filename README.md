LAVORO PER:
User story #3:
Come Pablo
vorrei poter collaborare col team Presto
in modo tale da poter avere unʼentrata extra.
ACCEPTANCE CRITERIA:
Un utente registrato viene reso revisore tramite un comando d'automazione
I revisori possono accedere ad una sezione a loro dedicata
Lista di annunci da revisionare
Da visualizzare uno alla volta, dal meno recente
Bottone accetta annuncio
Bottone rifiuta annuncio
Creare una vista "lavora con noi" in cui lʼutente registrato, tramite un form, richiede di
diventare revisore e al submit far partire una mail con i dettagli della richiesta
EXTRA:
Permetti a un revisore di annullare l'ultima operazione effettuat



CREARE VISTA : LAVORA CON NOI!

DUNQUE LAVORIAMO CON ORDINE: 1-CREA VISTE, 2-CREA FORM PER CHI FA REGISTRAZIONE(DISCORSO AUTH) - E PER DISCORSO RUOLO REVISORE(FORM); 
MAIL: INVIO AUTOMATICO DI MAIL PER: I DETTAGLI RICHIESTA 



AVVISO INVIO DI RICHIESTA: 
RESA DI RUOLO AL UTENTE; DOPO LA REGISTRAZIONE DEV'ESSER POSSIBILE RENDERLO ANCHE UN REVISIONATORE; IN TAL CASO: 
ACCEPTANCE CRITERIA; SE VUOI ESSERE UN RUOLO DIVERSO 

COMANDO PER CAMBIO STATO UTENTE: AREA DEDITA(X RUOLO);

IMPLEMENTAZIONE FORM PER LA REGISTRAZIONE
CONFIGURAZIONE E INVIO AUTOMATICO, MAIL CON DETTAGLI RICHIESTA AL SUBMIT,



PERMESSO ALLA REVISIONE AVVIENE SOLAMENTE TRAMITE CREANDO RUOLO A CHI DI UTENTE ENTRA A CONOSCERE IL SITO , APPROCCIANDO AD UN ALTRA MANIERA; OVVERO:
CREA AREA DEDICATA
VISUALIZZAZZIONE AREA DIA NNUJNCI DA REVISIONARE
ORDINE A QUESTI ANNUNCI, POICHE' VOGLIANO VEDERSI SOLO I + RECENTI
2 BOTTONI PER SCEGLIERE TRA ACCETTA O RIFIUTA L'ANNUNCIO!


FUNZIONALITA EXTRA ANNULLAMNETO DELLA OPERAZIONE ULTIMA DA PARTE DEL REVISORE

QUANDO UN UTENTE SI REGISTRA IL SISTEMA HA D'INVIARE EMAIL DI BENVENUTO.
EVENTI & LISTENER

php artisan make:mail NomeMaillable

metodo; 
envelope, content, attachments- 
Connessione ad EventServiceProvider
Registred / evento generato
listener, SendEmail.
oggetto:nome,mail


SISTEMA REGISTRAZIONE ED INVIATA MAIL ( VERIFICA PER CUI UN UT E' A RUOLO REVISORE )

3 CONCETTI FONDAMENTALI PER IL CICLO DI VITA DELL'INVIO SONO:
-Mail
La facade mail, è l innesco  punto centralizzante per richiedere invio mail
-Mailable
modello con le classi php che rappresenta di struttura esatta per comporre messaggio d'invio
-Mailer
sono la configurazione e definiscono i servizi (locali o remoti)

per un architettura solida dle viaggio che deve interpercorrere questo processo della mial, evento deve avvenirsi, ad un output pulito si usano classi, ed un pacchetto di laravel breeze, lasciando ascoltato evento del registrated, dal sendEmailVerif...

Quindi una mail avrà: INVOLUCRO, Definiti: oggetto, mittente, destinatario

IL CONTENUTO: template blade aiutano per rendere visivo corpo di messaggio













funzione form





<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {

        // cambia tipo input
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        // cambia icona
        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash-fill');
    });
</script>