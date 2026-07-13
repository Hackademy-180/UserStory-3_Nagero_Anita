<x-layout>
    <h1>BENVENUTO REVISORE!</h1>




    <!-- Form per accettare -->
<form action="{{ route('revisor.accept', ['article' => $article_to_check]) }}" method="POST">
    @csrf 
    <!-- Dico a Laravel che questa è una richiesta PATCH, anche se il form html supporta solo POST -->
    @method('PATCH')
    <button type="submit" class="btn btn-success">Accetta</button>
</form>
</x-layout>