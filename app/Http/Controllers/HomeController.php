<?php

namespace App\Http\Controllers;

use App\Models\CategoriaProduto;
use App\Models\Produto;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categorias = CategoriaProduto::with('categoriaFilhas')
            ->whereNull('id_categoria_pai')
            ->orderBy('nome')
            ->get();

        $produtos = Produto::with('categoria')
            ->orderBy('nome')
            ->take(8)
            ->get();

        return view('cliente.pagina_principal', compact('categorias', 'produtos'));
    }
}