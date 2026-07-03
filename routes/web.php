<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CarrinhoController;
use App\Http\Controllers\CidadeController;
use App\Http\Controllers\EnderecoController;
use App\Http\Controllers\CategoriaProdutoController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VendaController;
use App\Http\Controllers\Admin\ConfiguracaoController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Rotas públicas
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Cursos públicos da vitrine
Route::get('/cursos', [ProdutoController::class, 'listCliente'])
    ->name('produtos.listar.publico');

Route::get('/cursos/{slug}', [ProdutoController::class, 'showCliente'])
    ->name('produtos.detalhes.publico');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.admin_pagina');
    }

    return redirect()->route('cliente.pagina_principal');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Perfil
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Rotas de Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'nivel:Administrador'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/pagina', [AdminController::class, 'index'])->name('admin_pagina');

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

    // Categorias de produtos
    Route::get('/categorias-produto', [CategoriaProdutoController::class, 'list'])->name('categorias_produto.listar');
    Route::get('/categorias-produto/criar', [CategoriaProdutoController::class, 'create'])->name('categorias_produto.create');
    Route::post('/categorias-produto', [CategoriaProdutoController::class, 'store'])->name('categorias_produto.store');
    Route::get('/categorias-produto/{categoriaProduto}/editar', [CategoriaProdutoController::class, 'edit'])->name('categorias_produto.edit');
    Route::put('/categorias-produto/{categoriaProduto}', [CategoriaProdutoController::class, 'update'])->name('categorias_produto.update');
    Route::delete('/categorias-produto/{categoriaProduto}', [CategoriaProdutoController::class, 'destroy'])->name('categorias_produto.destroy');

    // Produtos/Cursos
    Route::get('/produtos', [ProdutoController::class, 'list'])->name('produtos.listar');
    Route::get('/produtos/criar', [ProdutoController::class, 'create'])->name('produtos.create');
    Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');
    Route::get('/produtos/{id}/editar', [ProdutoController::class, 'edit'])->name('produtos.editar');
    Route::put('/produtos/{id}', [ProdutoController::class, 'update'])->name('produtos.update');
    Route::delete('/produtos/{id}', [ProdutoController::class, 'destroy'])->name('produtos.destroy');

    // Fotos dos produtos/cursos
    Route::delete('/produtos/{idProduto}/fotos/{idFoto}', [ProdutoController::class, 'destroyFoto'])
        ->name('produtos.fotos.destroy');
    
    Route::get('/configuracoes', [ConfiguracaoController::class, 'edit'])->name('configuracoes.edit');
    Route::put('/configuracoes', [ConfiguracaoController::class, 'update'])->name('configuracoes.update');
});

/*
|--------------------------------------------------------------------------
| Rotas de Cliente
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'nivel:Cliente'])->prefix('cliente')->name('cliente.')->group(function () {

    Route::get('/pagina', [HomeController::class, 'index'])->name('pagina_principal');

    // Endereços
    Route::get('/enderecos', [EnderecoController::class, 'list'])->name('enderecos.listar');
    Route::delete('/enderecos/{id}', [EnderecoController::class, 'destroy'])->name('enderecos.destroy');
    Route::get('/enderecos/criar', [EnderecoController::class, 'create'])->name('enderecos.create');
    Route::post('/enderecos/criar', [EnderecoController::class, 'store'])->name('enderecos.store');
    Route::get('/enderecos/{id}/editar', [EnderecoController::class, 'edit'])->name('enderecos.editar');
    Route::put('/enderecos/{id}', [EnderecoController::class, 'update'])->name('enderecos.update');
    Route::get('/buscar-cidades/{estado}', [EnderecoController::class, 'buscarCidades'])->name('enderecos.buscar_cidades');

    // Carrinho
    Route::get('/carrinho', [CarrinhoController::class, 'index'])->name('carrinho.index');
    Route::post('/carrinho/{id}', [CarrinhoController::class, 'adicionar'])->name('carrinho.adicionar');
    Route::patch('/carrinho/{id}', [CarrinhoController::class, 'atualizar'])->name('carrinho.atualizar');
    Route::delete('/carrinho/{id}', [CarrinhoController::class, 'remover'])->name('carrinho.remover');
    Route::delete('/carrinho', [CarrinhoController::class, 'limpar'])->name('carrinho.limpar');

    // Vendas / Checkout
    Route::get('/checkout', [VendaController::class, 'checkout'])->name('vendas.checkout');
    Route::post('/checkout', [VendaController::class, 'finalizar'])->name('vendas.finalizar');
    Route::get('/vendas/{id}/sucesso', [VendaController::class, 'sucesso'])->name('vendas.sucesso');

    // Minhas compras
    Route::get('/minhas-compras', [VendaController::class, 'minhasCompras'])->name('vendas.minhas_compras');
    Route::get('/minhas-compras/{id}', [VendaController::class, 'detalheCompra'])->name('vendas.detalhe_compra');

    // Meus cursos
    Route::get('/meus-cursos', [VendaController::class, 'meusCursos'])->name('vendas.meus_cursos');
    Route::get('/meus-cursos/{slug}', [VendaController::class, 'assistirCurso'])->name('vendas.assistir');
});

/*
|--------------------------------------------------------------------------
| Logout temporário
|--------------------------------------------------------------------------
*/

Route::get('/sair', function () {
    auth()->logout();
    return redirect('/login');
});

require __DIR__.'/auth.php';