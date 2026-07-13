<x-layout>
    <div class="container mt-5">
        <h1 class="mb-4">Ultimi articoli</h1>

        @if($articles->isEmpty())
            <p>Nessun articolo pubblicato.</p>
        @else
            <div class="row">
                @foreach($articles as $article)

                <i class="bi bi-balloon-heart-fill"></i>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $article->title }}</h5>
                                <p class="card-text">{{ Str::limit($article->body, 100) }}</p>
                                <a href="{{ route('article.show', $article) }}" class="btn btn-primary">
                                    Leggi di più
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>
