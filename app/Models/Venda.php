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

    // Many-to-One: uma venda pertence a um usuário
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Many-to-One: uma venda pertence a um endereço
    public function endereco(): BelongsTo
    {
        return $this->belongsTo(Endereco::class, 'id_endereco');
    }

    // Many-to-Many: uma venda possui vários produtos (pivot com quantidade e subtotal)
    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(Produto::class, 'venda_produto', 'id_venda', 'id_produto')
                    ->withPivot('quantidade', 'subtotal')
                    ->withTimestamps();
    }
}