
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur</title>
</head>
<body>
    <h1>Ajouter un utilisateur</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <label for="name">Nom :</label>
        <input type="text" id="name" name="name"
               value="{{ old('name') }}" required>
        <br><br>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email"
               value="{{ old('email') }}" required>
        <br><br>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password"
               name="password" minlength="8" required>
        <br><br>

        <label for="password_confirmation">Confirmer le mot de passe :</label>
        <input type="password" id="password_confirmation"
               name="password_confirmation" minlength="8" required>
        <br><br>

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="{{ route('users.index') }}">Retour aux utilisateurs</a></p>
</body>
</html>
