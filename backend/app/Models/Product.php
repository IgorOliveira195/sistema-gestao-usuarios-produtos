<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;
    /**
     * Nome da tabela
     */
    protected $table = 'produtos';

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome',
        'preco',
        'descricao',
        'user_id'
    ];

    /**
     * Cast de tipos
     */
    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
        ];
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
     * Relacionamento: Produto pertence a um usuário
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
