
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un produit</title>
</head>
<body>
    <h1>Ajouter un produit</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/produits" method="POST">
        @csrf

        <label for="designation_p">Nom du produit :</label>
        <input type="text" id="designation_p"
               name="designation_p" value="{{ old('designation_p') }}" required>
        <br><br>

        <label for="type_p">Catégorie :</label>
        <input type="text" id="type_p"
               name="type_p" value="{{ old('type_p') }}" required>
        <br><br>

        <label for="prix_ht">Prix HT (€) :</label>
        <input type="number" id="prix_ht"
               name="prix_ht" step="0.01" min="0"
               value="{{ old('prix_ht') }}" required>
        <br><br>

        <label for="stock_p">Quantité en stock :</label>
        <input type="number" id="stock_p"
               name="stock_p" min="0"
               value="{{ old('stock_p', 0) }}" required>
        <br><br>

        <label for="ppromo">Promotion (%) :</label>
        <input type="number" id="ppromo"
               name="ppromo" step="0.01" min="0" max="100"
               value="{{ old('ppromo', 0) }}">
        <br><br>

        <label for="date_in">Date d'entrée :</label>
        <input type="date" id="date_in"
               name="date_in" value="{{ old('date_in', date('Y-m-d')) }}" required>
        <br><br>

        <button type="submit">Enregistrer le produit</button>
    </form>

    <p><a href="/produits">Retour au catalogue</a></p>
</body>
</html>
