<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoriaProduto extends Model
{
    use SoftDeletes;

    protected $table = 'categorias_produto';
    protected $fillable = [
        'nome',
        'id_categoria_pai'
    ];

    // Auto-relacionamento
    public function categoriaPai(): BelongsTo{
        return $this->belongsTo(CategoriaProduto::class, 'id_categoria_pai');
    }
    public function categoriaFilhas(): HasMany{
        return $this->hasMany(CategoriaProduto::class, 'id_categoria_pai');
    }

    // One-to-Many
    public function produtos(): HasMany{
        return $this->hasMany(Produto::class, 'id_categoria');
    }
}

