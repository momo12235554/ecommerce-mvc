
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des produits</title>
</head>
<body>
    <h1>Catalogue des produits</h1>
    @auth
    <p>Connecté : {{ auth()->user()->name }}</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Se déconnecter</button>
    </form>
@endauth

    @if($produits->isEmpty())
        <p>Aucun produit disponible pour le moment.</p>
    @else
        <table border="1">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix HT</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produits as $produit)
                    <tr>
                        <td>{{ $produit->designation_p }}</td>
                        <td>{{ $produit->type_p }}</td>
                        <td>{{ $produit->prix_ht }} €</td>
                        <td>{{ $produit->stock_p }}</td>
                        <td>
    <a href="{{ route('produits.edit', $produit) }}">Modifier</a>

    <form action="{{ route('produits.destroy', $produit) }}"
          method="POST"
          style="display:inline;"
          onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">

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
</body>
</html>
