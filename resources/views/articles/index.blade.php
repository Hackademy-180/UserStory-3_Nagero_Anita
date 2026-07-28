<x-layout>
    <div class="container my-5">
        <div class="row">
            <div class="col-12 text-center mb-5">


                <h1 class="display-4 fw-bold">
                    {{ isset($category) ? "Annunci per la categoria: $category->name" : "Tutti gli Annunci" }}
                </h1>
            </div>
        </div>

        <div class="row">
            @forelse($articles as $article)
                <div class="col-12 col-md-6 col-lg-4 mb-4">

                    <div class="card shadow-sm h-100 border-0">
                   
                        <img src="https://picsum.photos/400/300" class="card-img-top" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">{{ $article->title }}</h5>
                            <p class="card-text text-truncate">{{ $article->description }}</p>
                            <p class="fw-bold text-primary mt-auto">{{ $article->price }}€</p>
                            <a href="{{ route('article.show', $article) }}" class="btn btn-outline-primary w-100">Vedi Dettaglio</a>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <small class="text-muted">Categoria: {{ $article->category->name }}</small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h3>Non ci sono ancora annunci in questa sezione.</h3>
                </div>
            @endforelse
        </div>

        
        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links() }}
        </div>
    </div>
</x-layout>
