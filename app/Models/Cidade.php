<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Estado;
use App\Models\Endereco;

class Cidade extends Model
{
    protected $table = 'cidades';
    protected $fillable = [
        'nome',
        'id_estado'
    ];

    // Many-to-One
    public function estado(): BelongsTo{
        return $this->belongsTo(Estado::class, 'id_estado');
    }

    // One-to-Many
    public function enderecos(): HasMany{
        return $this->hasMany(Endereco::class, 'id_cidade');
    }
}
