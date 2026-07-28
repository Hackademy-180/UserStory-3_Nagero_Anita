<x-layout>


<main class="container">
    <div class="row g-3">
        <div class="col-12">
           
            <h1>Benvenuto nella visione degli Annunci completi!</h1>
            
            <div class="container mt-5">
                <img src="" alt="">
                
                
                <p class="text-center fs-2">Prezzo: {{ $article->price }}  </p>
                
                <p class="text-center">Descrizione {{ $article->description }}</p>
                
                <p class="text-center">Categoria: {{ $article->category->name }}</p>
            </div>
            
        </div>
        </div>
        </main>


</x-layout>