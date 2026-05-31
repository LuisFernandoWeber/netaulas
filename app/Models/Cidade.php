<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
