<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>acceuil</title>
</head>
<body>
    <a href="{{ route('deconnexion') }}" class="logout-btn">Se déconnecter</a>
    <div class="container">
        <h1>Bienvenue sur la page d'accueil</h1>
        <p>Cette page est le point de départ de votre application.</p>
        <nav>
            <ul>
                <li><a href="{{ route('produits.add') }}">Ajouter un produit</a></li>
                <li><a href="{{ route('produits.show') }}">Voir les produits</a></li>
            </ul>
        </nav>    
    </div>
    <script>window.addEventListener('pageshow', function(event) {
    // Vérifie si la page est chargée depuis le cache (persisted = true)
    if (event.persisted) {
        window.location.reload();
    }
    });
    
    </script>
</body>
</html>