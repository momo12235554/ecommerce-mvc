
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>
    <h1>Connexion</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <label for="email">Email :</label>
        <input type="email" id="email" name="email"
               value="{{ old('email') }}" required>
        <br><br>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password"
               name="password" required>
        <br><br>

        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
