<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        {{-- LOGO --}}
        <a class="navbar-brand fw-bold text-primary" href="{{ route('homepage') }}">Presto.it</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            {{-- LINK SINISTRA --}}
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homepage') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('article.index') }}">Tutti gli Annunci</a>
                </li>
            </ul>

            {{-- LINK se ospite --}}
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                @guest
                    {{-- VISIBILE SE NON LOGGATO --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Accedi</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm ms-lg-2 px-3" href="{{ route('register') }}">Registrati</a>
                    </li>
                @else
                    {{-- VISIBILE SOLO SE LOGGATO --}}
                    <li class="nav-item me-3">
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('article.create') }}">Inserisci Annuncio</a>
                    </li>

                    {{-- ZONA REVISORE (Solo se; true) --}}
                    @if(Auth::user()->is_revisor)
                        <li class="nav-item me-3">
                            <a class="nav-link btn btn-outline-danger btn-sm position-relative" href="{{ route('revisor.index') }}">
                                Zona Revisore
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ \App\Models\Article::where('is_accepted', null)->count() }}
                                </span>
                            </a>
                        </li>
                    @endif

                    {{-- DROPDOWN UTENTE --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                            Ciao, {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="{{ route('become.revisor') }}">Lavora con noi</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                {{-- LOGOUT SICURO --}}
                                <form action="/logout" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger border-0 bg-transparent w-100 text-start">Esci</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
