<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class NivelAcesso extends Model
{
    protected $table = 'niveis_acesso';
    protected $fillable = [
        'nome'
    ];

    //Many-to-One
    public function users(): HasMany{
        return $this->hasMany(User::class, 'id_nivel_acesso');
    }
}
