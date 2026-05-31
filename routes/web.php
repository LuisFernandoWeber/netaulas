<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CidadeController;
use App\Http\Controllers\EnderecoController;
use App\Http\Controllers\CategoriaProdutoController;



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

// Perfil de acesso (gerado automáticamente)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Rotas de admin -> admin.
Route::middleware(['auth', 'nivel:Administrador'])->prefix('admin')->name('admin.')->group(function () {
    // Pagina principal
    Route::get('/pagina', fn() => view('admin.admin_pagina'))->name('admin_pagina');

    // Usuários
    Route::get('/usuarios', [RegisteredUserController::class, 'list'])->name('usuarios.listar');
    Route::delete('/usuarios/{id}', [RegisteredUserController::class, 'destroy'])->name('usuarios.destroy');
    Route::get('/usuarios/criar', [RegisteredUserController::class, 'createAdmin'])->name('usuarios.create');
    Route::post('/usuarios/criar', [RegisteredUserController::class, 'storeAdmin'])->name('usuarios.store');
    Route::get('/admin/usuarios/{id}/editar', [RegisteredUserController::class, 'edit'])->name('usuarios.editar'); 
    Route::put('/admin/usuarios/{id}', [RegisteredUserController::class, 'update'])->name('usuarios.update');

    // Cidades
    Route::get('/cidades', [CidadeController::class, 'list'])->name('cidades.listar');
    Route::delete('/cidades/{id}', [CidadeController::class, 'destroy'])->name('cidades.destroy');
    Route::get('/cidades/criar', [CidadeController::class, 'create'])->name('cidades.create');
    Route::post('/cidades/criar', [CidadeController::class, 'store'])->name('cidades.store');
    Route::get('/cidades/{id}/editar', [CidadeController::class, 'edit'])->name('cidades.editar');
    Route::put('/cidades/{id}', [CidadeController::class, 'update'])->name('cidades.update');

    //Categorais produtos
    Route::get('/categorias-produto', [CategoriaProdutoController::class, 'list'])->name('categorias_produto.listar');
    Route::get('/categorias-produto/criar', [CategoriaProdutoController::class, 'create'])->name('categorias_produto.create');
    Route::post('/categorias-produto', [CategoriaProdutoController::class, 'store'])->name('categorias_produto.store');
    Route::get('/categorias-produto/{categoriaProduto}/editar', [CategoriaProdutoController::class, 'edit'])->name('categorias_produto.edit');
    Route::put('/categorias-produto/{categoriaProduto}', [CategoriaProdutoController::class, 'update'])->name('categorias_produto.update');
    Route::delete('/categorias-produto/{categoriaProduto}', [CategoriaProdutoController::class, 'destroy'])->name('categorias_produto.destroy');


});

// Rotas de cliente
Route::middleware(['auth', 'nivel:Cliente'])->prefix('cliente')->name('cliente.')->group(function () {
    // Pagina principal
    Route::get('/pagina', fn() => view('cliente.pagina_principal'))->name('pagina_principal');

    // Enderecos
    Route::get('/enderecos', [EnderecoController::class, 'list'])->name('enderecos.listar');
    Route::delete('/enderecos/{id}', [EnderecoController::class, 'destroy'])->name('enderecos.destroy');
    Route::get('/enderecos/criar', [EnderecoController::class, 'create'])->name('enderecos.create');
    Route::post('/enderecos/criar', [EnderecoController::class, 'store'])->name('enderecos.store');
    Route::get('/enderecos/{id}/editar', [EnderecoController::class, 'edit'])->name('enderecos.editar');
    Route::put('/enderecos/{id}', [EnderecoController::class, 'update'])->name('enderecos.update');
    Route::get('/buscar-cidades/{estado}', [EnderecoController::class, 'buscarCidades'])->name('enderecos.buscar_cidades');


});



// TEMPORARIO - CRAIR USUÁRIOS ---- SOMENTE USUARIOS ADM PODEM CRAR E POR ENQUANTO TODOS PODEM





// APENAS PARA TESTE, remover depois porque logout é uma funcão e não uma rota e tava com preguisa de adicionar um botão em todas as views
Route::get('/sair', function () {
    auth()->logout();
    return redirect('/login');
});



require __DIR__.'/auth.php';
