<x-layout>






    <div class="container login" style="max-width: 450px; margin-top: 60px;">
        <h2 class="mb-4 text-center">Login</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" class="form-control"
                       value="{{ old('email') }}" autocomplete="email" required>
            </div>

            {{-- <div class="mb-3">
                <input id="password" type="password" name="password" class="form-control" required>
                <label for="password" class="form-label">Password</label>
            </div> --}}
                       {{-- PASSWORD CON OCCHIO --}}
            <div class="mb-3 position-relative" autocomplete="current-password">
                <label for="password" class="form-label">Password</label>

                <input id="password" type="password" name="password" class="form-control" required>

                <i class="bi bi-eye-slash-fill"
                   id="togglePassword"
                   style="position:absolute; right:12px; top:38px; cursor:pointer; font-size:1.2rem;">
                </i>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Ricordami</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Accedi</button>

            <div class="text-center mt-3">
                <a href="{{ route('password.request') }}">Password dimenticata?</a>
            </div>
        </form>
    </div>
</x-layout>
