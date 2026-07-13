<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">

    <a class="navbar-brand" href="{{ route('home') }}">
      BLOG_US3
      <img src="/media/logo.jpg" alt="logo" style="height: 40px; width: 40px;">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link" href="{{ route('home') }}">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('article.index') }}">Tutti gli annunci</a>
        </li>

     
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('work-with-us') }}">Work With Us</a>
        </li>

{{-- Link revisore: visibile solo ai revisori loggati --}}
@auth
    @if(auth()->user()->role === 'revisor')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('revisor.index') }}">Dashboard Revisore</a>
        </li>
    @endif
@endauth

        {{-- Dashboard revisore: visibile solo ai revisori --}}

      </ul>

      {{-- Auth: login/register oppure nome utente e logout --}}
      <ul class="navbar-nav ms-auto">
        @guest
          <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('register') }}">Register</a>
          </li>
        @endguest

        @auth
          <li class="nav-item">
            <span class="nav-link">Ciao, {{ auth()->user()->name }}</span>
          </li>
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="btn btn-link nav-link">Logout</button>
            </form>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('article.create') }}">+ Inserisci Annuncio</a>
          </li>
        @endauth


      </ul>

    </div>
  </div>
</nav>
