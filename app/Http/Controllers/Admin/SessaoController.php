<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class SessaoController extends Controller
{
    public function formulario(): Response
    {
        return Inertia::render('Admin/Login');
    }

    public function entrar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'usuario' => ['required', 'string', 'max:60'],
            'password' => ['required', 'string', 'max:200'],
        ]);

        $chave = 'login:'.Str::lower($dados['usuario']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($chave, 5)) {
            throw ValidationException::withMessages([
                'usuario' => 'Muitas tentativas. Aguarde '.RateLimiter::availableIn($chave).' segundos.',
            ]);
        }

        if (! Auth::attempt($dados)) {
            RateLimiter::hit($chave, 60);

            throw ValidationException::withMessages(['usuario' => 'Usuário ou senha inválidos.']);
        }

        RateLimiter::clear($chave);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.roupas.index'));
    }

    public function sair(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
