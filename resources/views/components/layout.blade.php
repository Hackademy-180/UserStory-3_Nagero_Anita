<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presto.it</title>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
 
      {{-- BOOTSTRAP --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/cyborg/bootstrap.min.css">


    {{-- AGGIUNTA AI: Stili di Livewire --}}
    @livewireStyles
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <x-navbar />

    <main class="flex-fill">
        {{ $slot }}
    </main>

    <x-footer />
    
    {{-- AGGIUNTA AI: Script di Livewire --}}
    @livewireScripts
    
    {{-- Bootstrap JS (Versione corretta 5.3.3 ) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
