<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Services\FormatService;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * Os atributos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'senha',
    ];

    /**
     * Os atributos que devem ser ocultos na serialização.
     */
    protected $hidden = [
        'senha',
        'remember_token',
    ];

    /**
     * Define como os atributos devem ser convertidos.
     */
    protected function casts(): array
    {
        return [
            'senha' => 'hashed',
            'email_verified_at' => 'datetime',
        ];
    }

    /**
     * Substitui o campo de senha para autenticação
     */
    public function getAuthPassword()
    {
        return $this->senha;
    }

    /**
     * Formatador automático do CPF ao salvar no banco
     */
    public function setCpfAttribute($value)
    {
        $this->attributes['cpf'] = FormatService::formatarCpf($value);
    }

    /**
     * Retorna o CPF sem formatação (apenas números)
     */
    public function getCpfNumericoAttribute()
    {
        return FormatService::limparCpf($this->cpf);
    }

    /**
     * Accessor para formatar created_at como string brasileira para exibição
     */
    public function getCreatedAtBrAttribute()
    {
        return $this->created_at ? $this->created_at->format('d/m/Y') : null;
    }

    /**
     * Accessor para formatar updated_at como string brasileira para exibição
     */
    public function getUpdatedAtBrAttribute()
    {
        return $this->updated_at ? $this->updated_at->format('d/m/Y') : null;
    }

    /**
     * Relacionamento: Usuário tem muitos produtos
     */
    public function produtos(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
