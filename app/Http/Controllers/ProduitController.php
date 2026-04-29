<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    //les fonction show
    //afficher index
    public function showIndex()
    {
        // Logic to show the index page
        return view('index');
        
    }

    // Afficher la liste des produits
    public function showProduits(){
        $produits = Produit::all();
        return view('produit/produits', ['produits' => $produits]);
    }

    // Afficher les détails d'un produit
    public function showProduitsDetails($id = null)
    {
        // Logic to show product details
        $produit = Produit::find($id);
        if ($produit) {
            return view('produit/details_produit', ['produit' => $produit]);
        }
        abort(404); // Product not found
    }

    // Afficher le formulaire d'ajout d'un produit
    public function showProduitsAdd()
    {
        // Logic to show the add product form
        return view('produit/ajouter_produit');
    }
    
    public function showProduitsEdit($id)
    {
        // Logic to show the edit product form
        $produit = Produit::find($id);
        if ($produit) {
            return view('produit/edit_produit', ['produit' => $produit]);
        }
        abort(404); // Product not found
    }

    public function storeImage(Request $request)
    {
         // Initialize image path
        $imagePath = null;
        // Handle file upload if an image is provided
        if ($request->hasFile('image_produit')) {
            $file = $request->file('image_produit');
            $filename = 'image_produit'
            . '_' . now()->format('Y-m-d_H-i-s') 
            . '.' . $file->getClientOriginalExtension();

            $imagePath = $file->storeAs('productimages',
                                    $filename,
                                    'public');
        }
                                
        // Logic to store a new product
        return $imagePath;
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
            'image_produit' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Validate image file
        ]);
       // Store the image if provided
       $imagePath = $this->storeImage($request);
       // If no image is provided, set it to null
       $validatedData['image_produit'] = $imagePath?? null;

        // Logic to add a product
        $existe = Produit::where('nom',$validatedData['name'])
            ->where('prix', $validatedData['price'])
            ->exists();

        if ($existe) {
            return redirect()->back()->withErrors(['Le produit existe déjà']);
        } else {
            $produit = Produit::create(
                [
                    'nom' => $validatedData['name'],
                    'prix' => $validatedData['price'],
                    'description' => $validatedData['description'],
                    'product_image_url' => $validatedData['image_produit'],
                ]
            );
            if (!$produit) {
                return redirect()->back()->withErrors(['Product could not be created']);
            }
        }
        // For example, you might save the product to the database here
        return redirect()->route('produits.show');
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
            'image_produit' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Validate image file
        ]);
        // delete old image if exists
        if ($request->hasFile('image_produit')) {
            $oldImagePath = Produit::find($id)->product_image_url;
            if ($oldImagePath) {
                Storage::disk('public')->delete($oldImagePath);
            }
            // Store the image if provided
            $imagePath = $this->storeImage($request);
            // If no image is provided, set it to null
            $validatedData['image_produit'] = $imagePath ?? null;
        }
        else {
            $validatedData['image_produit'] = Produit::find($id)->product_image_url;
        }
         $existe = Produit::where('nom', $validatedData['name'])
            ->where('prix', $validatedData['price'])
            ->exists();
        if ($existe && $validatedData['name'] != Produit::find($id)->nom && $validatedData['price'] != Produit::find($id)->prix) {
            // If the product already exists with a different name, return an error
            return redirect()->back()->withErrors(['Le produit existe déjà']);
                }
        // Logic to update a product
        $produit = Produit::find($id);
        if ($produit) {
            $produit->update([
                'nom' => $validatedData['name'],
                'prix' => $validatedData['price'],
                'description' => $validatedData['description'],
                'product_image_url' => $validatedData['image_produit'],
            ]);
            return redirect()->route('produits.details.show', $produit->id);
        }
        return redirect()->back()->withErrors(['Product not found']);
    }

    public function delete($id)
    {
        // Logic to delete a product
        $produit = Produit::find($id);
        if ($produit) {
            $produit->delete();
            return redirect()->route('produits.show');
        }
        return redirect()->route('produits.show')->withErrors(['Product not found']);
    }
}
