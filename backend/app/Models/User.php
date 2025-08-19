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

    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'senha',
    ];


    protected $hidden = [
        'senha',
        'remember_token',
    ];


    protected function casts(): array
    {
        return [
            'senha' => 'hashed',
            'email_verified_at' => 'datetime',
        ];
    }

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
     * Retorna o CPF sem formatação
     */
    public function getCpfNumericoAttribute()
    {
        return FormatService::limparCpf($this->cpf);
    }


    public function getCreatedAtBrAttribute()
    {
        return $this->created_at ? $this->created_at->format('d/m/Y') : null;
    }


    public function getUpdatedAtBrAttribute()
    {
        return $this->updated_at ? $this->updated_at->format('d/m/Y') : null;
    }


    public function produtos(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
