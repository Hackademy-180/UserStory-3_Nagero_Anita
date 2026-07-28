{{-- <!DOCTYPE html>
<html>
<head>
    <title>Richiesta Revisore - Presto.it</title>
</head>
<body>
    <h1>Un utente ha chiesto di diventare revisore</h1>
    <h2>Ecco i suoi dati:</h2>
    <p><b>Nome:</b> {{ $user->name }}</p>
    <p><b>Email:</b> {{ $user->email }}</p>
    <p>Se vuoi renderlo revisore, clicca sul link qui sotto:</p>
   
    <a href="{{ route('make.revisor', compact('user')) }}">Rendi Revisore</a>
</body>
</html> --}}


<!DOCTYPE html>
<html>
<head>
    <title>Richiesta Revisore</title>
</head>
<body style="font-family: sans-serif; line-height: 1.6;">
    <h2>Un utente vuole diventare revisore</h2>
    <p><strong>Nome:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p>Per approvare la sua candidatura, clicca sul link qui sotto:</p>
    
    {{-- AGGIUNTA AI: Link alla rotta per rendere l'utente revisore --}}
    <a href="{{ route('make.revisor', ['user' => $user->id]) }}" 
       style="display: inline-block; padding: 10px 20px; background-color: #0d6efd; color: white; text-decoration: none; border-radius: 5px;">
       Rendi Revisore
    </a>
</body>
</html>
