<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/css_produit/edit_produit.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Edit Product</title>
</head>
<body>
    <a href="#" onclick="history.back();">← Back</a>
    <div class="container">
        <h1>Edit Product</h1>
         @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
          @endif
        <form action="{{ route('produits.edit', $produit->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div>
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="{{ $produit->nom }}" autocomplete="off" required>
            </div>
            <div>
                <label for="price">Price:</label>
                <input type="number" id="price" name="price" value="{{ $produit->prix }}" min=0 autocomplete="off" required>
            </div>
            <div>
                <label for="description">Description:</label>
                <textarea id="description" name="description">{{ $produit->description }}</textarea>
            </div>
            <div>
                <label for="image_produit">Product Image:</label>
                <input type="file" id="image_produit" name="image_produit">
            </div>
            <button type="submit">Update Product</button>
        </form>
    </div>
</body>
</html>