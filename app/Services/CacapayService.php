<?php

namespace App\Services;

use App\Models\Configuracao;
use Illuminate\Support\Facades\Http;

class CacapayService
{
    public function consultarPagamento(string $cpf, float $valor, int $vendaId): array
    {
        $url = Configuracao::getValor('cacapay_url');
        $token = Configuracao::getValor('cacapay_token');

        if (!$url || !$token) {
            return [
                'aprovado' => false,
                'mensagem' => 'Caçapay não configurado.',
            ];
        }

        $response = Http::withToken($token)
            ->acceptJson()
            ->post(rtrim($url, '/') . '/pagamentos', [
                'cpf' => $cpf,
                'valor' => $valor,
                'venda_id' => $vendaId,
            ]);

        if (!$response->successful()) {
            return [
                'aprovado' => false,
                'mensagem' => 'Erro ao consultar Caçapay.',
            ];
        }

        return $response->json();
    }
}