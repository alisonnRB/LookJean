<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoupasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('roupas', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->decimal('preco');
            $table->integer('desconto')->default(0);
            $table->string('keywords');
            $table->integer('quantidade')->default(1);
            $table->string('imagem1')->nullable();
            $table->string('imagem2')->nullable();
            $table->string('imagem3')->nullable();
            $table->string('imagem4')->nullable();
            $table->string('imagem5')->nullable();


            $table->unsignedBigInteger('descricao_id');
            $table->unsignedBigInteger('tamanho_id');
            $table->unsignedBigInteger('categoria_id');


            $table->foreign('descricao_id')->references('id')->on('descricaos')->onDelete('cascade');
            $table->foreign('tamanho_id')->references('id')->on('tamanhos')->onDelete('cascade');
            $table->foreign('categoria_id')->references('id')->on('categorias')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('roupas');
    }
}
