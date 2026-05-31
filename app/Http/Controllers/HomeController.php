<?php

namespace App\Http\Controllers;

use App\Models\CategoriaProduto;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categorias = CategoriaProduto::with('categoriaFilhas')
            ->whereNull('id_categoria_pai')
            ->orderBy('nome')
            ->get();

        return view('cliente.pagina_principal', compact('categorias'));
    }
}