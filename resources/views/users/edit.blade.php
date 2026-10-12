
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un utilisateur</title>
</head>
<body>
    <h1>Modifier un utilisateur</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nom :</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $user->name) }}" required>
        <br><br>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email"
               value="{{ old('email', $user->email) }}" required>
        <br><br>

        <label for="password">Nouveau mot de passe :</label>
        <input type="password" id="password"
               name="password" minlength="8">
        <p>Laisser vide pour conserver le mot de passe actuel.</p>

        <label for="password_confirmation">Confirmer le nouveau mot de passe :</label>
        <input type="password" id="password_confirmation"
               name="password_confirmation" minlength="8">
        <br><br>

        <button type="submit">Enregistrer les modifications</button>
    </form>

    <p><a href="{{ route('users.index') }}">Retour aux utilisateurs</a></p>
</body>
</html>
