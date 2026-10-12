
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des utilisateurs</title>
</head>
<body>
    <h1>Gestion des utilisateurs</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <p><a href="{{ route('users.create') }}">Ajouter un utilisateur</a></p>

    @if($users->isEmpty())
        <p>Aucun utilisateur pour le moment.</p>
    @else
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <a href="{{ route('users.edit', $user) }}">Modifier</a>

                            <form action="{{ route('users.destroy', $user) }}"
                                  method="POST"
                                  style="display:inline"
                                  onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p><a href="/produits">Voir les produits</a></p>
</body>
</html>
