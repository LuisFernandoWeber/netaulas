<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Venda extends Model
{
    use SoftDeletes;

    protected $table = 'vendas';

    protected $fillable = [
        'user_id',
        'id_endereco',
        'valor_total',
        'status_pagamento',
        'cacapay_transaction_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function endereco(): BelongsTo
    {
        return $this->belongsTo(Endereco::class, 'id_endereco');
    }

    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(Produto::class, 'venda_produto', 'id_venda', 'id_produto')
                    ->withPivot('quantidade', 'subtotal')
                    ->withTimestamps();
    }

    public function getStatusPagamentoLabelAttribute(): string
    {
        return match ($this->status_pagamento) {
            'aprovado' => 'Aprovado',
            'negado' => 'Negado',
            'erro' => 'Erro no pagamento',
            'pendente' => 'Pendente',
            default => 'Não informado',
        };
    }

    public function getStatusPagamentoClasseAttribute(): string
    {
        return match ($this->status_pagamento) {
            'aprovado' => 'bg-green-500/90 text-white',
            'negado' => 'bg-red-500/90 text-white',
            'erro' => 'bg-orange-500/90 text-white',
            'pendente' => 'bg-yellow-500/90 text-white',
            default => 'bg-gray-500/90 text-white',
        };
    }

    public function pagamentoAprovado(): bool
    {
        return $this->status_pagamento === 'aprovado';
    }
}