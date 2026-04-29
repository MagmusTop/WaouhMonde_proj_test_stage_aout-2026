<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/css_produit/ajouter_produit.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Ajouter un produit</title>
</head>
<body>

    <form action="{{ route('index.show') }}" method="GET">
        <button type="submit">Retour à l'accueil</button>
    </form>
    <h1>Ajouter un nouveau produit</h1>
    <div class="container">
        <form action="{{route('produits.show')}}" method="GET">
            <button type="submit">Liste des produits</button>
        </form>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

        <form action="{{ route('produits.add')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <label for="name">Nom du produit:</label>
            <input type="text" id="name" name="name" autocomplete="off" required>
            
            <label for="price">Prix:</label>
            <input type="number" id="price" name="price" autocomplete="off" min=0 required>

            <label for="description">Description:</label>
            <textarea id="description" name="description"></textarea>

            <label for="image">Image du produit:</label>
            <input type="file" id="image_produit" name="image_produit" accept="image/*">

            <button type="submit">Ajouter</button>
        </form>
    </div>
</body>
</html>