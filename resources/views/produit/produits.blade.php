<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/css_produit/produits.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>produits</title>
</head>
<body>
    <!--retour index-->
    <form action="{{ route('index.show') }}" method="GET" class="form_index">
        <button type="submit">Retour à l'accueil</button>
    </form>
    <h1>Produits disponibles:</h1>
    @if($produits->isEmpty())
        <p>Aucun produit trouvé</p>
    @endif
    @if($produits->isNotEmpty())
        <table>
            <tr>
                <th>Produit</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
            @foreach($produits as $produit)
                <tr class="produit-row">
                    <td><img class="product-image" id="image-produit" src="{{ asset('storage/' . $produit->product_image_url) }}" alt="{{ $produit->nom }}"></td>
                    <td>{{ $produit->nom }}</td>
                    <td>{{ $produit->prix }} f</td>
                    <td class="actions_form">
                        <form action="{{ route('produits.details.show', $produit->id) }}" method="GET">
                            <button type="submit" class="actions">
                                <img class="svg-icon" src="{{asset('icon/details-sf-svg-icon.svg')}}" alt="details" title="details">
                            </button>
                        </form>
                        <form action="{{route('produits.edit' ,$produit->id) }}" method="get">
                            <button type="submit" class="actions">
                                <img class="svg-icon" src="{{asset('icon/edit-clipboard-svg-icon.svg')}}" alt="modifier" title="modifier">
                            </button>
                        </form>
                        <form action="{{ route('produits.delete', $produit->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="actions" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                <img class="svg-icon" src="{{asset('icon/delete-svg-icon.svg')}}" alt="supprimer" title="supprimer">
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
     @endif
     <a href="{{ route('produits.add') }}">Ajouter un produit</a>
     <script>
        imageProduit = document.getElementById('image-produit');
        
        if (imageProduit.src=="") {
           imageProduit.alt = "";
            }
     </script>
</body>
</html>