<x-layout>
    <div class="container mt-5">
        <h1 class="mb-4">Lavora con noi</h1>

        <p>Compila il form per richiedere di diventare revisore.</p>

        <form method="POST" action="{{ route('become.revisor') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Messaggio</label>
                <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>

            <button class="btn btn-primary">Invia richiesta</button>
        </form>
    </div>
</x-layout>
