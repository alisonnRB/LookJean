<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Adm;

class AdmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Adm::create([
            'usuario' => 'alison',
            'cpf' => '000',
            'senha' => bcrypt('minhasenha')
        ]);
    }
}
