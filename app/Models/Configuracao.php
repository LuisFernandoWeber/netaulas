<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracao extends Model
{
    protected $table = 'configuracoes';

    protected $fillable = [
        'chave',
        'valor',
    ];

    public static function getValor(string $chave, ?string $padrao = null): ?string
    {
        return self::where('chave', $chave)->value('valor') ?? $padrao;
    }

    public static function setValor(string $chave, ?string $valor): void
    {
        self::updateOrCreate(
            ['chave' => $chave],
            ['valor' => $valor]
        );
    }
}