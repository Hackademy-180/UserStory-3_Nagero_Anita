<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <h1 class="mb-4 text-center">Lavora con noi</h1>
                <p class="text-center">Compila il form per richiedere di diventare revisore.</p>

                {{--Form per la rotta POST che invii da revisore la richiesta --}}
                <form method="POST" action="{{ route('revisor.send_email') }}" class="p-4 shadow rounded bg-white">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Messaggio</label>
                        <textarea name="message" class="form-control" rows="4" required></textarea>
                    </div>

                    <button class="btn btn-primary w-100">
                        <i class="bi bi-person-square me-2"></i>
                        Invia richiesta
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout>
