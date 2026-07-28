

        <x-layout>
              <div class="container mt-3">
        {{-- MESSAGGI Alert-  di successo --}}
        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
  
    <div class="container-fluid bg-light vh-100">
    
        <div class="row pt-5">
            <div class="col-12 text-center">


                <h1 class="display-1 fw-bold text-primary">Presto.it</h1>
                <p class="lead text-secondary">Il portale che serve a una buon navigazione.</p>
                
                {{-- SEZIONE SE SEI OSPITE --}}
                @guest
                    <div class="mt-4">
                        <a href="/register" class="btn btn-primary btn-lg px-5 shadow">Inizia ora</a>
                    </div>
                    {{-- CICLO PER ALTRIMENTI, CONDIZIONE; --}}
                @else
                    <div class="mt-4">
                        <h3 class="text-dark">Bentornato, {{ Auth::user()->name }}!</h3>
                        <p>Cosa vuoi fare oggi?</p>
                        <a href="{{ route('become.revisor') }}" class="btn btn-outline-secondary">Lavora con noi</a>
                    </div>
                @endauth
            </div>
        </div>

        <div class="container mt-5">
            <div class="row">
                <div class="col-12">


                    <h2 class="mb-4">Ultimi Annunci</h2>
                </div>
       
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Esempio Annuncio</h5>
                            <p class="card-text">Questa è una prova di come appariranno i tuoi lavori.</p>
                            <a href="#" class="btn btn-primary btn-sm">Vedi dettaglio</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
