<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Categoria::create([
            'nome' => 'camisas',
            'genero' => 'feminino',
        ]);

        Categoria::create([
            'nome' => 'bermudas',
            'genero' => 'feminino',
        ]);

        Categoria::create([
            'nome' => 'blusas',
            'genero' => 'feminino',
        ]);

        Categoria::create([
            'nome' => 'calças',
            'genero' => 'feminino',
        ]);

        Categoria::create([
            'nome' => 'vestidos conjuntos',
            'genero' => 'feminino',
        ]);

        //

        Categoria::create([
            'nome' => 'conjuntos',
            'genero' => 'masculino',
        ]);

        Categoria::create([
            'nome' => 'bermudas',
            'genero' => 'masculino',
        ]);

        Categoria::create([
            'nome' => 'calças',
            'genero' => 'masculino',
        ]);

        Categoria::create([
            'nome' => 'blusas',
            'genero' => 'masculino',
        ]);

        Categoria::create([
            'nome' => 'camisas',
            'genero' => 'masculino',
        ]);
    }
}
