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
use App\Http\Controllers\UserController;

Route::get('/users', [UserController::class, 'index'])
    ->name('users.index');

Route::get('/users/create', [UserController::class, 'create'])
    ->name('users.create');

Route::post('/users', [UserController::class, 'store'])
    ->name('users.store');

Route::get('/users/{user}/edit', [UserController::class, 'edit'])
    ->name('users.edit');

Route::put('/users/{user}', [UserController::class, 'update'])
    ->name('users.update');

Route::delete('/users/{user}', [UserController::class, 'destroy'])
    ->name('users.destroy');