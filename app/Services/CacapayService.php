<?php

namespace App\Services;

use App\Models\Configuracao;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CacapayService
{
    public function consultarPagamento(string $cpf, string $email, float $valor, int $vendaId): array
    {
        $url = Configuracao::getValor('cacapay_url');
        $token = Configuracao::getValor('cacapay_token');

        if (!$url || !$token) {
            return [
                'aprovado' => false,
                'mensagem' => 'Caçapay não configurado.',
            ];
        }

        $urlChamada = rtrim($url, '/') . '/api/compras';

        $payload = [
            'cpf' => preg_replace('/\D/', '', $cpf),
            'email' => $email,
            'nome' => auth()->user()->name ?? auth()->user()->nome ?? 'Cliente',
            'valor' => round($valor, 2),
            'venda_id' => $vendaId,
            'token' => trim($token),
        ];

        try {
            $response = Http::acceptJson()
                ->post($urlChamada, $payload);
        } catch (\Exception $e) {
            Log::error('Erro ao conectar no Caçapay', [
                'url' => $urlChamada,
                'payload' => $payload,
                'erro' => $e->getMessage(),
            ]);

            return [
                'aprovado' => false,
                'mensagem' => 'Não foi possível conectar ao sistema de pagamento.',
            ];
        }

        $dados = $response->json();

        Log::info('Resposta Caçapay', [
            'url' => $urlChamada,
            'payload' => $payload,
            'status_http' => $response->status(),
            'resposta_json' => $dados,
            'resposta_texto' => $response->body(),
        ]);

        $statusNome = strtolower((string) data_get($dados, 'status.nome'));

        $aprovado =
            $response->successful() &&
            (
                ($dados['aprovado'] ?? false) === true ||
                ($dados['success'] ?? false) === true ||
                $statusNome === 'aprovado' ||
                $statusNome === 'aprovada' ||
                $statusNome === 'pago' ||
                $statusNome === 'sucesso'
            );

        return [
            'aprovado' => $aprovado,
            'transaction_id' => data_get($dados, 'id')
                ?? data_get($dados, 'transaction_id')
                ?? data_get($dados, 'transacao_id')
                ?? null,
            'mensagem' => data_get($dados, 'mensagem')
                ?? data_get($dados, 'message')
                ?? data_get($dados, 'erro')
                ?? data_get($dados, 'error')
                ?? ($aprovado ? 'Pagamento aprovado pelo Caçapay.' : 'Pagamento negado pelo Caçapay.'),
        ];
    }
}