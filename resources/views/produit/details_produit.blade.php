<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/css_produit/details_produit.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Détails du produit</title>
</head>
<body>
    <div class="main_container">
        <a href="{{ route('produits.show') }}">Liste des produits</a>
        <div class="card_container">
            @if ($produit->product_image_url)
                <img src="{{ asset('storage/' . $produit->product_image_url) }}" alt="{{ $produit->nom }}">
            @endif
            <div class="card_content">
                <div class="card_info">
                    <p><strong>Nom:</strong> {{ $produit->nom }}</p>
                    <p><strong>Prix:</strong> {{ $produit->prix }} €</p>
                </div>
                <p><strong>Description:</strong></p>
                <p id="description">{!! (nl2br(e($produit->description))) !!}</p>
            </div>
        </div>
        <div class="actions">
            <form action="{{ route('produits.edit', $produit->id) }}" method="GET">
                <button type="submit">Modifier</button>
            </form>
            <form action="{{ route('produits.delete', $produit->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        </div>
    </div>
</body>
</html>