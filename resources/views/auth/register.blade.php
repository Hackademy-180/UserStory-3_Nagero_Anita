<x-layout >



    <div class="container register-style" style="max-width: 450px; margin-top: 60px;">
        <h2 class="mb-4 text-center">Registrati</h2>
        
{{-- MESSAGGI ERRORI --}}

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif



        {{-- form registra --}}
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nome</label>
                <input id="name" type="text" name="name" class="form-control"
                       value="{{ old('name') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" class="form-control"
                       value="{{ old('email') }}" autocomplete="email" required>
            </div>

            {{-- PASSWORD  --}}
            <div class="mb-3 position-relative">
                <label for="password" class="form-label">Password</label>

                <input id="password" type="password" name="password" class="form-control" autocomplete="new-password" required>

              
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Conferma Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="form-control" autocomplete="new-password" required>
            </div>

            <button type="submit" class="btn btn-success w-100">Registrati</button>
        </form>
           <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Ricordami</label>
            </div>

    </div>
</x-layout>
