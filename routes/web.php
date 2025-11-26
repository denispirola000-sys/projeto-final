<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TipoProdutoController;

// Rota Inicial
Route::get('/', function () {
    return view('welcome');
});

// Rota do Painel
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rota de Perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- ROTAS DO PAINEL DE ADMIN
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    // Rota principal do admin
    Route::get('/', function () {
        return redirect()->route('admin.products.index');
    })->name('dashboard');

    // CRUD de Produtos
    Route::resource('products', ProductController::class);

    // CRUD de Tipos de Produto
    Route::resource('tipos', TipoProdutoController::class);
});

// Rotas de Autenticação
require __DIR__.'/auth.php';
