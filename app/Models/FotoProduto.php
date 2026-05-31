<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;


class FotoProduto extends Model
{
    use SoftDeletes;

    protected $table = 'fotos_produto';

    protected $fillable = [
        'nome',
        'caminho',
        'capa',
        'id_produto',
    ];

    // Many-to-One
    public function produto(): BelongsTo{
        return $this->belongsTo(Produto::class, 'id_produto');
    }
}
