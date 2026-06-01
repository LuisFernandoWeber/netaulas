<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'cpf',
        'rg',
        'data_nascimento',
        'telefone',
        'email',
        'password',
        'id_nivel_acesso'
    ];

    
    // Many-to-One
    public function nivelAcesso(): BelongsTo{
        return $this->belongsTo(NivelAcesso::class, 'id_nivel_acesso');
    }
    // One-to-Many
    public function enderecos(): HasMany { 
        return $this->hasMany(Endereco::class); 
    }

    public function isAdmin(): bool
    {
        return $this->nivelAcesso?->nome === 'Administrador';
    }

    public function isCliente(): bool
    {
        return $this->nivelAcesso?->nome === 'Cliente';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
