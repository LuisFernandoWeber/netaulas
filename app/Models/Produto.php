<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Produto extends Model
{
    use SoftDeletes;

    protected $table = 'produtos';

    protected $fillable = [
        'nome',
        'descricao',
        'quantidade',
        'slug',
        'valor',
        'url_video',
        'id_categoria'
    ];

    public function setNomeAttribute(string $value): void
    {
        $this->attributes['nome'] = $value;

        if (empty($this->attributes['slug'])) {
            $this->attributes['slug'] = self::gerarSlugUnico($value);
        }
    }

    public static function gerarSlugUnico(string $nome, ?int $ignorarId = null): string
    {
        $slug = Str::slug($nome);
        $slugBase = $slug;
        $contador = 1;

        while (
            static::where('slug', $slug)
                ->when($ignorarId, fn($q) => $q->where('id', '!=', $ignorarId))
                ->exists()
        ) {
            $slug = "{$slugBase}-{$contador}";
            $contador++;
        }

        return $slug;
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaProduto::class, 'id_categoria');
    }

    // One-to-Many
    public function fotos(): HasMany
    {
        return $this->hasMany(FotoProduto::class, 'id_produto');
    }

    public function vendas(): BelongsToMany{
        return $this->belongsToMany(Venda::class, 'venda_produto', 'id_produto', 'id_venda');
    }
}
