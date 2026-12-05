<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Midia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MidiaController extends Controller
{
    public function editar(): Response
    {
        return Inertia::render('Admin/Midias');
    }

    public function salvar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'telefone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9()+\-\s]+$/'],
            'whatsapp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9()+\-\s]+$/'],
            'instagram' => ['nullable', 'url:https', 'max:200'],
            'facebook' => ['nullable', 'url:https', 'max:200'],
            'email' => ['nullable', 'email', 'max:120'],
        ]);

        (Midia::first() ?? new Midia)->fill($dados)->save();

        return back()->with('sucesso', 'Mídias atualizadas.');
    }
}
