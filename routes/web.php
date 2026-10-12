<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ProduitController;

Route::get('/produits', [ProduitController::class, 'index']);
Route::get('/produits/create', [ProduitController::class, 'create']);
Route::post('/produits', [ProduitController::class, 'store']);
Route::get('/produits/{produit}/edit', [ProduitController::class, 'edit'])
    ->name('produits.edit');
Route::put('/produits/{produit}', [ProduitController::class, 'update'])
    ->name('produits.update');
Route::delete('/produits/{produit}', [ProduitController::class, 'destroy'])
    ->name('produits.destroy');