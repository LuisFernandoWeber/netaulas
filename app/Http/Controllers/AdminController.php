<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use App\Models\CategoriaProduto;
use App\Models\Cidade;
use App\Models\Produto;
use App\Models\Venda;

class AdminController extends Controller
{
    // Função responsável por retornar os dados administrativo de quantidade para a view
    public function index(): View{
        $totalUsuarios = User::count();
        $totalCidades = Cidade::count();
        $totalCategorias = CategoriaProduto::whereNull("id_categoria_pai")->count();
        $totalCursos = Produto::where('quantidade', '>', 0)->count();
        $cursosSemEstoque = Produto::where("quantidade", 0)->count();
        $totalVendas = Venda::count();


        // Categorias mais populares
        $categoriasMaisPopulares = CategoriaProduto::whereNull('id_categoria_pai')->withCount('produtos')
        ->orderByDesc('produtos_count')
        ->take(5)
        ->get();

        // Receita por dia no mês atual
        $receitaMensal = Venda::selectRaw('DATE(created_at) as dia, SUM(valor_total) as total')
        ->whereYear('created_at', now()->year)
        ->whereMonth('created_at', now()->month)
        ->groupBy('dia')
        ->orderBy('dia')
        ->get();


        return view('admin.admin_pagina', compact(
            'totalUsuarios',
            'totalCidades',
            'totalCategorias',
            'totalCursos',
            'cursosSemEstoque',
            'totalVendas',
            'categoriasMaisPopulares',
            'receitaMensal'
        ));
    }

    
}
