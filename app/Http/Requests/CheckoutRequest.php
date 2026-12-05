<?php

namespace App\Http\Requests;

use App\Models\Pedido;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** CPF não é pedido de propósito: uma demonstração não precisa dele. */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:60'],
            'sobrenome' => ['required', 'string', 'max:80'],
            'email' => ['required', 'string', 'email', 'max:120'],
            'telefone' => ['required', 'string', 'max:20', 'regex:/^[0-9()+\-\s]{8,20}$/'],
            'cep' => ['required', 'string', 'regex:/^\d{5}-?\d{3}$/'],
            'endereco' => ['required', 'string', 'max:150'],
            'numero' => ['required', 'string', 'max:20'],
            'complemento' => ['nullable', 'string', 'max:80'],
            'bairro' => ['required', 'string', 'max:80'],
            'cidade' => ['required', 'string', 'max:80'],
            'forma_pagamento' => ['required', Rule::in(Pedido::FORMAS_PAGAMENTO)],
        ];
    }
}
