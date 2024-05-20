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
            'nome' => 'calça',
            'genero' => 'masculino',
        ]);

        Categoria::create([
            'nome' => 'camiseta',
            'genero' => 'masculino',
        ]);

        Categoria::create([
            'nome' => 'calça',
            'genero' => 'feminino',
        ]);

        Categoria::create([
            'nome' => 'camiseta',
            'genero' => 'feminino',
        ]);
    }
}
