<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuracao;
use Illuminate\Http\Request;

class ConfiguracaoController extends Controller
{
    public function edit()
    {
        return view('admin.configuracoes.edit', [
            'cacapay_url' => Configuracao::getValor('cacapay_url'),
            'cacapay_token' => Configuracao::getValor('cacapay_token'),
            'ga4_id' => Configuracao::getValor('ga4_id'),
        ]);
    }

    public function update(Request $request)
    {
        $dados = $request->validate([
            'cacapay_url' => ['nullable', 'url'],
            'cacapay_token' => ['nullable', 'string'],
            'ga4_id' => ['nullable', 'string', 'max:50'],
        ]);

        foreach ($dados as $chave => $valor) {
            Configuracao::setValor($chave, $valor);
        }

        return redirect()
            ->route('admin.configuracoes.edit')
            ->with('success', 'Configurações salvas com sucesso.');
    }
}