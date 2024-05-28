<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    //
    public function create($list){
        $cliente = Cliente::create([
            'nome' => $list['nome'],
            'sobrenome' => $list['sobrenome'],
            'telefone' => $list['telefone'],
            'email'  => $list['email'],
            'endereco' => $list['endereco'],
            'numero' => $list['numero'],
            'complemento' => $list['complemento'],
            'bairro'  => $list['bairro'],
            'cpf'  => $list['cpf'],
            'cep'  => $list['cep'],
        ]);

        return $cliente->id;
    }

    public function delete($id){
        Cliente::where('id', $id)->delete();
    }
}
