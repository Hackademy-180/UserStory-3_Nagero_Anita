<x-layout>

{{-- MAIN --}}
    <main class="container py-5">
        <div class="row g-4 text-center">
            <div class="col-12">
                <h1>BENVENUTO REVISORE!</h1>
               
            </div>
        </div>

        {{-- ciclo ARTICLE DA REVISIONARE: visibile solo se esiste un annuncio --}}
     
       @if($article_to_check)
       {{-- card centrale  --}}
            <div class="row justify-content-center mt-5">
                {{-- dettagli revisore --}}
                <div class="col-12 col-md-8 p-5 shadow rounded bg-light">
                    <h2>{{ $article_to_check->title }}</h2>

                    {{-- AUTORE NOME UT- --}}
                    <p class="text-muted">Autore: {{ $article_to_check->user->name }}</p>
                    <hr>
                    {{-- DESCRIZIONE ANNUNCIO --}}
                    <p class="lead">{{ $article_to_check->description }}</p>
                    <h4 class="text-primary">{{ $article_to_check->price }}€</h4>
                    

                    {{-- AZIONE PULSANTI (RIF.ACC. ARTICOLO) --}}
                    <div class="d-flex justify-content-around mt-5">
                     

                        {{--REJECT --}}
                        <form action="{{ route('revisor.reject_article', ['article' => $article_to_check]) }}" method="POST">
                            @csrf 

                            {{-- METODO --}}
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger px-5 shadow">Rifiuta</button>
                        </form>

                       {{-- ACCEPT --}}
                        <form action="{{ route('revisor.accept_article', ['article' => $article_to_check]) }}" method="POST">
                            @csrf 
                            @method('PATCH')
                            <button type="submit" class="btn btn-success px-5 shadow">Accetta</button>
                        </form>
                    </div>
                </div>
            </div>
        @else

            <div class="row mt-5">
                <div class="col-12 text-center">
                    {{-- ALER : NO REVIONARE --}}
                    <div class="alert alert-info shadow-sm py-4">
                        <h3>Ottimo lavoro! Non ci sono annunci da revisionare al momento.</h3>
                        <a href="{{ route('homepage') }}" class="btn btn-primary mt-3">Torna alla Home</a>
                    </div>
                </div>
            </div>
        @endif 
    </main>
</x-layout>
