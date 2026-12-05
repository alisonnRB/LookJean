<?php

namespace Tests\Feature;

use App\Models\Adm;
use App\Models\Categoria;
use App\Models\Roupa;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        config(['loja.admin' => ['usuario' => 'gerente', 'senha' => 'senha-de-teste-longa']]);
        $this->seed(DatabaseSeeder::class);
    }

    private function dadosDaRoupa(array $extra = []): array
    {
        return [
            'nome' => 'Peça Nova', 'categoria_id' => Categoria::first()->id, 'preco' => '99.90', 'desconto' => 0,
            'quantidade' => 5, 'tamanhos' => ['GG'], 'descricao' => ['Algodão'], ...$extra,
        ];
    }

    /** PNG de 1x1, para não depender da extensão GD. */
    private function png(string $nome = 'foto.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nome, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ));
    }

    public function test_painel_exige_login(): void
    {
        $roupa = Roupa::first();

        foreach (['/admin/roupas', '/admin/pedidos', '/admin/vendas', '/admin/midias', '/admin/destaques', '/admin/categorias'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }

        $this->delete("/admin/roupas/{$roupa->id}")->assertRedirect('/admin/login');
        $this->assertModelExists($roupa);
    }

    public function test_login_e_bloqueio_apos_tentativas(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['usuario' => 'gerente', 'password' => 'errada']);
        }

        $this->post('/admin/login', ['usuario' => 'gerente', 'password' => 'senha-de-teste-longa'])->assertSessionHasErrors('usuario');
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/admin/login', ['usuario' => 'gerente', 'password' => 'senha-de-teste-longa'])->assertRedirect('/admin/roupas');
        $this->assertAuthenticated();
    }

    public function test_senha_curta_nao_cria_administrador(): void
    {
        Adm::query()->delete();
        config(['loja.admin.senha' => 'curta']);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, Adm::count());
    }

    public function test_cadastra_e_edita_roupa_com_imagem(): void
    {
        $this->actingAs(Adm::sole());

        $this->post('/admin/roupas', $this->dadosDaRoupa(['novas' => [$this->png()]]))->assertSessionHasNoErrors();
        $roupa = Roupa::latest('id')->first();
        $this->assertSame(9990, $roupa->preco);
        Storage::disk('public')->assertExists($roupa->imagens[0]);

        // Caminho que não é da peça é ignorado.
        $this->put("/admin/roupas/{$roupa->id}", $this->dadosDaRoupa(['manter' => [$roupa->imagens[0], '../../.env']]))
            ->assertSessionHasNoErrors();
        $this->assertSame([$roupa->imagens[0]], $roupa->fresh()->imagens);
    }

    public function test_recusa_svg_e_php(): void
    {
        $this->actingAs(Adm::sole());
        $svg = UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $php = UploadedFile::fake()->createWithContent('x.png', '<?php echo 1;');

        $this->post('/admin/roupas', $this->dadosDaRoupa(['novas' => [$svg]]))->assertSessionHasErrors('novas.0');
        $this->post('/admin/roupas', $this->dadosDaRoupa(['novas' => [$php]]))->assertSessionHasErrors('novas.0');
    }

    public function test_destaque_so_aceita_link_interno(): void
    {
        $this->actingAs(Adm::sole());

        foreach (['javascript:alert(1)', 'https://example.com', '//example.com', '/\\example.com'] as $link) {
            $this->post('/admin/destaques/1', ['titulo' => 'T', 'link' => $link])->assertSessionHasErrors('link');
        }

        $this->post('/admin/destaques/1', ['titulo' => 'T', 'link' => '/produtos?promocao=1'])->assertSessionHasNoErrors();
    }

    public function test_telas_do_painel_abrem(): void
    {
        $this->actingAs(Adm::sole());
        $roupa = Roupa::first();

        foreach (['/admin/roupas', '/admin/roupas/create', "/admin/roupas/{$roupa->id}/edit", '/admin/pedidos', '/admin/categorias', '/admin/destaques', '/admin/midias', '/admin/vendas'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
