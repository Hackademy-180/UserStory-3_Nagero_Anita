<x-layout>
    <div class="container mt-5">
        @if($article_to_check)
            <h1>Revisiona Articolo</h1>
            <h2>{{ $article_to_check->title }}</h2>
            <p>{{ $article_to_check->description }}</p>
            
            <form action="{{ route('revisor.accept', ['article' => $article_to_check]) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-success">Accetta</button>
            </form>
            <form action="{{ route('revisor.reject', ['article' => $article_to_check]) }}" method="POST" class="mt-2">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-danger">Rifiuta</button>
            </form>
        @else
            <p>Nessun articolo da revisionare.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Torna alla Home</a>
        @endif
    </div>
</x-layout>