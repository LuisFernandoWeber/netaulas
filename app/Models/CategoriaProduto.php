<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class CategoriaProduto extends Model
{
    protected $table = 'categorias_produto';
    protected $fillable = [
        'nome',
        'id_categoria_pai'
    ];


    public function categoriaPai(): BelongsTo{
        return $this->belongsTo(CategoriaProduto::class, 'id_categoria_pai');
    }
    public function categoriaFilhas(): HasMany{
        return $this->hasMany(CategoriaProduto::class, 'id_categoria_pai');
    }
}

