<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adms', function (Blueprint $table) {
            $table->id();
            $table->string('usuario')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('slug')->unique();
            $table->string('genero', 10)->index();
            $table->string('imagem')->nullable();
            $table->boolean('destaque')->default(false);
            $table->timestamps();
        });

        // Valores monetários sempre em centavos.
        Schema::create('roupas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias');
            $table->string('nome');
            $table->string('slug')->unique();
            $table->unsignedInteger('preco');
            $table->unsignedTinyInteger('desconto')->default(0);
            $table->json('tamanhos');
            $table->json('descricao');
            $table->string('palavras_chave')->default('');
            $table->unsignedInteger('quantidade')->default(0);
            $table->json('imagens');
            $table->timestamps();
        });

        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('nome');
            $table->string('sobrenome');
            $table->string('email')->index();
            $table->string('telefone', 20);
            $table->string('cep', 9);
            $table->string('endereco');
            $table->string('numero', 20);
            $table->string('complemento')->nullable();
            $table->string('bairro');
            $table->string('cidade');
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('frete');
            $table->unsignedInteger('total');
            $table->string('forma_pagamento', 10);
            $table->string('status', 10)->default('pago')->index();
            $table->string('codigo_rastreio', 40)->nullable();
            $table->timestamps();
        });

        // Guarda uma cópia do nome e do preço para o histórico não mudar com o estoque.
        Schema::create('pedido_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos')->cascadeOnDelete();
            $table->foreignId('roupa_id')->nullable()->constrained('roupas')->nullOnDelete();
            $table->string('nome');
            $table->string('imagem')->nullable();
            $table->string('tamanho', 4);
            $table->unsignedSmallInteger('quantidade');
            $table->unsignedInteger('preco');
        });

        Schema::create('destaques', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('posicao')->unique();
            $table->string('imagem');
            $table->string('titulo');
            $table->string('link')->default('/produtos');
            $table->timestamps();
        });

        Schema::create('midias', function (Blueprint $table) {
            $table->id();
            $table->string('telefone', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['midias', 'destaques', 'pedido_itens', 'pedidos', 'roupas', 'categorias', 'adms'] as $tabela) {
            Schema::dropIfExists($tabela);
        }
    }
};
