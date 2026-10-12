
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Authentification
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Pages accessibles uniquement aux utilisateurs connectés
Route::middleware('auth')->group(function () {

    // CRUD des produits
    Route::get('/produits', [ProduitController::class, 'index']);
    Route::get('/produits/create', [ProduitController::class, 'create']);
    Route::post('/produits', [ProduitController::class, 'store']);

    Route::get('/produits/{produit}/edit', [ProduitController::class, 'edit'])
        ->name('produits.edit');

    Route::put('/produits/{produit}', [ProduitController::class, 'update'])
        ->name('produits.update');

    Route::delete('/produits/{produit}', [ProduitController::class, 'destroy'])
        ->name('produits.destroy');

    // CRUD des utilisateurs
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
});
