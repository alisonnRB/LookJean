<?php

namespace Database\Seeders;

use App\Models\Adm;
use App\Models\Roupa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Pode rodar a cada inicialização: só cria o que ainda não existe. */
    public function run(): void
    {
        $this->criarAdm();

        if (Roupa::count() === 0) {
            $this->call(CatalogoSeeder::class);
        }
    }

    private function criarAdm(): void
    {
        $usuario = config('loja.admin.usuario');
        $senha = config('loja.admin.senha');

        if (Adm::exists()) {
            return;
        }

        // Não existe senha padrão: sem ADMIN_PASSWORD forte o painel fica sem usuário.
        if (! $usuario || strlen((string) $senha) < 12) {
            $this->command?->warn('Administrador não criado: defina ADMIN_USER e ADMIN_PASSWORD (12+ caracteres).');

            return;
        }

        Adm::create(['usuario' => $usuario, 'password' => $senha]);
    }
}
