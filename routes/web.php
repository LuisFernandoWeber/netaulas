<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* GERADO PELO BREEZE
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
*/
// Substitui o dashboard do Breeze
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.admin_pagina');
    }
    return redirect()->route('cliente.pagina_principal');
})->middleware(['auth'])->name('dashboard');


// Rota padrão
Route::get('/', function () {
    return redirect()->route('login');
});

// Perfil de acesso
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Rotas de admin
Route::middleware(['auth', 'nivel:Administrador'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pagina', fn() => view('admin.admin_pagina'))->name('admin_pagina');
});

// Rotas de cliente
Route::middleware(['auth', 'nivel:Cliente'])->prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/pagina', fn() => view('cliente.pagina_principal'))->name('pagina_principal');
});



// TEMPORARIO - CRAIR USUÁRIOS ---- SOMENTE USUARIOS ADM PODEM CRAR E POR ENQUANTO TODOS PODEM
Route::get('/usuarios/criar', [App\Http\Controllers\Auth\RegisteredUserController::class, 'createAdmin'])->name('usuarios.create');
Route::post('/usuarios/criar', [App\Http\Controllers\Auth\RegisteredUserController::class, 'storeAdmin'])->name('usuarios.store');




// APENAS PARA TESTE, remover depois porque logout é uma funcão e não uma rota e tava com preguisa de adicionar um botão em todas as views
Route::get('/sair', function () {
    auth()->logout();
    return redirect('/login');
});



require __DIR__.'/auth.php';
