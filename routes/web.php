<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProduitController;
use App\Http\Controllers\UserController;



//read/show
Route::middleware(['auth'])->group(function(){
    
    Route::get('/', [ProduitController::class, 'showIndex'])->name('index.show');
    
    Route::get('/produits', [ProduitController::class, 'showProduits'])->name('produits.show');
    
    Route::get('/produits/add', [ProduitController::class, 'showProduitsAdd'])->name('produits.add.show');
    Route::post('/produits/add', [ProduitController::class, 'store'])->name('produits.add');

    Route::get('/produits/details/{id?}', [ProduitController::class, 'showProduitsDetails'])->name('produits.details.show');

    Route::get('/produits/edit/{id}', [ProduitController::class, 'showProduitsEdit'])->name('produits.edit.show');
    
    
});
// web.php (ou api.php)
/*Route::get('/users/{user}/avatar', [UserController::class, 'avatar'])
    ->middleware('auth')
    ->name('image.filepath');*/

//connexion
Route::middleware(['guest'])->group(function() {
    Route::get('/connexion', [UserController::class, 'showConnexion'])->name('connexion.show');
    Route::get('/inscription', [UserController::class, 'showInscription'])->name('inscription.show');
    
    // Create
    Route::post('/connexion', [UserController::class, 'connexion'])->name('connexion');
    Route::post('/inscription', [UserController::class, 'inscription'])->name('inscription');
});
/* Route::get('/connexion', [UserController::class, 'showConnexion'])->name('connexion.show');
//inscription
Route::get('/inscription', [UserController::class, 'showInscription'])->name('inscription.show'); */
//deconnexion
Route::get('/deconnexion',[UserController::class, 'deconnexion'])->name('deconnexion');

//update

Route::put('/produits/edit/{id}', [ProduitController::class, 'update'])->name('produits.edit');

//delete

Route::delete('/produits/delete/{id}', [ProduitController::class, 'delete'])->name('produits.delete');
