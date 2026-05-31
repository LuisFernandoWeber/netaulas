<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Cidade;
use Illuminate\Database\Eloquent\SoftDeletes;

class Endereco extends Model
{
    use SoftDeletes;

    protected $table = 'enderecos';

    protected $fillable = [
        'descricao',
        'logradouro',
        'numero',
        'bairro',
        'id_cidade',
        'user_id'
    ];

    // Many-to-One
    public function cidade(): BelongsTo{
        return $this->belongsTo(Cidade::class, 'id_cidade');
    }

    // Many-to-One
    public function user(): BelongsTo{
        return $this->belongsTo(User::class, 'user_id');
    }
}
