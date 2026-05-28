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

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


//Rotas de admin
Route::middleware(['auth', 'nivel:Administrador'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pagina', fn() => view('admin.admin_pagina'))->name('admin_pagina');
});

//Rotas de cliente
Route::middleware(['auth', 'nivel:Cliente'])->prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/pagina', fn() => view('cliente.pagina_principal'))->name('pagina_principal');
});



require __DIR__.'/auth.php';
