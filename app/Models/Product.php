<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'descricao',
        'preco_venda',
        'preco_compra',
        'estoque',
        'imagem_url',
        'status',
        'data_validade',
        'tipo_produto_id',
    ];

    public function tipoProduto(): BelongsTo
    {
        return $this->belongsTo(TipoProduto::class);
    }
}
