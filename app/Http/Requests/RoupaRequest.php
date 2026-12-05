<?php

namespace App\Http\Requests;

use App\Models\Roupa;
use App\Support\Imagem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoupaRequest extends FormRequest
{
    public const MAX_IMAGENS = 5;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:120'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'preco' => ['required', 'numeric', 'min:1', 'max:100000', 'decimal:0,2'],
            'desconto' => ['required', 'integer', 'min:0', 'max:90'],
            'quantidade' => ['required', 'integer', 'min:0', 'max:100000'],
            'tamanhos' => ['required', 'array', 'min:1'],
            'tamanhos.*' => ['distinct', Rule::in(Roupa::TAMANHOS)],
            'descricao' => ['required', 'array', 'min:1', 'max:8'],
            'descricao.*' => ['required', 'string', 'max:120'],
            'palavras_chave' => ['nullable', 'string', 'max:255'],
            'manter' => ['nullable', 'array', 'max:'.self::MAX_IMAGENS],
            'manter.*' => ['string'],
            'novas' => ['nullable', 'array', 'max:'.self::MAX_IMAGENS],
            'novas.*' => Imagem::REGRAS,
        ];
    }
}
