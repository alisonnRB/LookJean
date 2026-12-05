<?php

namespace Tests\Feature;

use App\Models\Pedido;
use App\Models\Roupa;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Page;
use Tests\TestCase;

class LojaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    }

    private function dadosDoPedido(array $extra = []): array
    {
        return [
            'nome' => 'Maria', 'sobrenome' => 'Teste', 'email' => 'maria@example.com', 'telefone' => '(00) 90000-0000',
            'cep' => '01000-000', 'endereco' => 'Rua Um', 'numero' => '1', 'bairro' => 'Centro', 'cidade' => 'Cidade',
            'forma_pagamento' => 'pix', ...$extra,
        ];
    }

    private function adicionar(Roupa $roupa, int $quantidade = 1)
    {
        return $this->post('/carrinho', ['id' => $roupa->id, 'tamanho' => $roupa->tamanhos[0], 'quantidade' => $quantidade]);
    }

    public function test_paginas_publicas_abrem(): void
    {
        $roupa = Roupa::first();

        foreach (['/', '/produtos', "/produtos/{$roupa->slug}", '/carrinho', '/acompanhar', '/informacoes', '/admin/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_busca_nao_mostra_esgotados_nem_trata_curinga(): void
    {
        Roupa::where('slug', 'vestido-longo-rosa')->update(['quantidade' => 0]);

        // Antes o orWhere permitia que peças sem estoque aparecessem na busca.
        $this->get('/produtos?busca=rosa')->assertInertia(fn (Page $p) => $p->where('roupas.total', 0));
        $this->get('/produtos?busca=%25')->assertInertia(fn (Page $p) => $p->where('roupas.total', 0));
    }

    public function test_filtros_e_ordenacao(): void
    {
        $this->get('/produtos?genero=masculino&tamanho=GG&ordem=menor_preco')
            ->assertInertia(fn (Page $p) => $p->where('roupas.data.0.nome', 'Camiseta Raglan Preta e Branca'));
        $this->get('/produtos?ordem=drop')->assertSessionHasErrors('ordem');
    }

    public function test_compra_simulada_usa_precos_do_servidor_e_baixa_estoque(): void
    {
        $roupa = Roupa::where('slug', 'vestido-longo-rosa')->first();
        $estoque = $roupa->quantidade;
        $this->adicionar($roupa, 2)->assertSessionHasNoErrors();

        $this->post('/checkout', $this->dadosDoPedido(['total' => 1, 'frete' => 0, 'status' => 'entregue']))
            ->assertSessionHasNoErrors();

        $pedido = Pedido::sole();
        $this->assertSame(2 * $roupa->preco_final, $pedido->subtotal);
        $this->assertSame($pedido->subtotal + $pedido->frete, $pedido->total);
        $this->assertSame('pago', $pedido->status);
        $this->assertSame($estoque - 2, $roupa->fresh()->quantidade);
        $this->get("/pedido/{$pedido->codigo}")->assertOk();
    }

    public function test_nao_vende_alem_do_estoque_somando_tamanhos(): void
    {
        $roupa = Roupa::first();
        $roupa->update(['quantidade' => 3]);

        $this->post('/carrinho', ['id' => $roupa->id, 'tamanho' => 'GG', 'quantidade' => 2])->assertSessionHasNoErrors();
        $this->post('/carrinho', ['id' => $roupa->id, 'tamanho' => 'XG', 'quantidade' => 2])->assertSessionHasErrors('quantidade');
    }

    public function test_atualiza_e_remove_item_do_carrinho(): void
    {
        $roupa = Roupa::first();
        $item = ['id' => $roupa->id, 'tamanho' => $roupa->tamanhos[0]];
        $this->adicionar($roupa);

        $this->patch('/carrinho', [...$item, 'quantidade' => 3])->assertSessionHasNoErrors();
        $this->get('/carrinho')->assertInertia(fn (Page $p) => $p->where('carrinhoTotal', 3));

        $this->delete('/carrinho', $item)->assertSessionHasNoErrors();
        $this->get('/carrinho')->assertInertia(fn (Page $p) => $p->where('carrinhoTotal', 0));
    }

    public function test_estoque_que_acabou_cancela_o_checkout(): void
    {
        $roupa = Roupa::first();
        $this->adicionar($roupa, 2);
        $roupa->update(['quantidade' => 1]);

        $this->post('/checkout', $this->dadosDoPedido())->assertSessionHasErrors('carrinho');
        $this->assertSame(0, Pedido::count());
        $this->assertSame(1, $roupa->fresh()->quantidade);
    }

    public function test_pedido_alheio_exige_codigo_e_email(): void
    {
        $this->adicionar(Roupa::first());
        $this->post('/checkout', $this->dadosDoPedido());
        $codigo = Pedido::sole()->codigo;
        $this->flushSession();

        $this->get("/pedido/{$codigo}")->assertNotFound();
        $this->post('/acompanhar', ['codigo' => $codigo, 'email' => 'outra@example.com'])->assertSessionHasErrors('codigo');
        $this->post('/acompanhar', ['codigo' => $codigo, 'email' => 'MARIA@example.com'])->assertRedirect("/pedido/{$codigo}");
        $this->get("/pedido/{$codigo}")->assertOk();
    }
}
