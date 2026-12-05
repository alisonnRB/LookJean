<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Destaque;
use App\Models\Midia;
use App\Models\Roupa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = $this->categorias();
        $this->roupas($categorias);

        $this->copiar('banner-versoes.jpg', 'destaques');
        Destaque::updateOrCreate(['posicao' => 1], [
            'imagem' => 'destaques/banner-versoes.jpg',
            'titulo' => 'About a Girl: nossas várias versões',
            'link' => '/produtos?genero=feminino',
        ]);

        // Contatos fictícios.
        Midia::firstOrCreate([], [
            'telefone' => '(00) 0000-0000',
            'whatsapp' => '(00) 90000-0000',
            'instagram' => 'https://www.instagram.com/',
            'facebook' => 'https://www.facebook.com/',
            'email' => 'contato@example.com',
        ]);
    }

    /** @return array<string, Categoria> */
    private function categorias(): array
    {
        // chave => [nome, gênero, foto, card grande]
        $lista = [
            'vestidos-femininos' => ['Vestidos e conjuntos', 'feminino', 'vestido-midi-preto.png', true],
            'camisas-femininas' => ['Camisas', 'feminino', 'camisa-branca-fem.png', false],
            'bermudas-femininas' => ['Bermudas', 'feminino', 'bermuda-preta.png', false],
            'blusas-femininas' => ['Blusas', 'feminino', 'blusa-gola-alta.png', false],
            'calcas-femininas' => ['Calças', 'feminino', 'jeans-wide.png', false],
            'conjuntos-masculinos' => ['Conjuntos', 'masculino', 'look-blazer.png', true],
            'bermudas-masculinas' => ['Bermudas', 'masculino', 'bermuda-linho.png', false],
            'camisas-masculinas' => ['Camisas', 'masculino', 'camiseta-raglan.png', false],
            'calcas-masculinas' => ['Calças', 'masculino', 'jeans-masc.png', false],
            'blusas-masculinas' => ['Blusas', 'masculino', 'moletom-cinza.png', false],
        ];

        $categorias = [];

        foreach ($lista as $slug => [$nome, $genero, $foto, $destaque]) {
            $this->copiar($foto, 'categorias');
            $categorias[$slug] = Categoria::updateOrCreate(['slug' => $slug], [
                'nome' => $nome,
                'genero' => $genero,
                'imagem' => "categorias/{$foto}",
                'destaque' => $destaque,
            ]);
        }

        return $categorias;
    }

    /** @param array<string, Categoria> $categorias */
    private function roupas(array $categorias): void
    {
        // [nome, categoria, foto, preço em reais, desconto %, estoque, tamanhos, descrição, palavras-chave]
        $t = Roupa::TAMANHOS;
        $lista = [
            ['Vestido Longo Preto com Fenda', 'vestidos-femininos', 'vestido-longo-preto.png', 189.90, 0, 12, $t, ['Viscose com elastano', 'Fenda lateral', 'Decote em V', 'Manga curta'], 'vestido longo preto festa'],
            ['Vestido Longo Rosa', 'vestidos-femininos', 'vestido-rosa.png', 249.90, 10, 8, ['GG', 'XG', 'XGG'], ['Tule com forro', 'Busto com decote em V', 'Alças com babado', 'Cintura marcada'], 'vestido longo rosa madrinha festa'],
            ['Vestido Longo Vinho', 'vestidos-femininos', 'vestido-vinho.png', 199.90, 0, 10, $t, ['Viscose', 'Saia em camadas', 'Alças largas', 'Decote quadrado'], 'vestido longo vermelho vinho'],
            ['Vestido Midi Preto de Alças', 'vestidos-femininos', 'vestido-midi-preto.png', 169.90, 15, 15, $t, ['Crepe', 'Decote quadrado', 'Modelagem evasê', 'Bolsos laterais'], 'vestido midi preto basico'],
            ['Vestido Justo Animal Print', 'vestidos-femininos', 'vestido-estampado.png', 139.90, 0, 9, ['GG', 'XG'], ['Malha com elastano', 'Alças finas', 'Comprimento no joelho'], 'vestido curto estampado onca balada'],
            ['Macacão Longo Floral', 'vestidos-femininos', 'macacao-floral.png', 219.90, 20, 7, $t, ['Viscose estampada', 'Amarração na cintura', 'Calça pantalona'], 'macacao floral estampado verao'],
            ['Macacão Utilitário Escuro', 'vestidos-femininos', 'macacao-jeans.png', 229.90, 0, 6, ['XG', 'XGG', 'XLG'], ['Jeans leve', 'Decote transpassado', 'Punho na barra', 'Bolsos'], 'macacao jeans cinza'],
            ['Conjunto Cropped e Saia Floral', 'vestidos-femininos', 'conjunto-floral.png', 179.90, 0, 11, $t, ['Duas peças', 'Cropped ombro a ombro', 'Saia midi com amarração'], 'conjunto cropped saia floral praia'],
            ['Conjunto Preto com Saia de Fenda', 'vestidos-femininos', 'conjunto-fenda.png', 189.90, 0, 5, ['GG', 'XG', 'XGG'], ['Duas peças', 'Top com tiras', 'Saia longa com fenda'], 'conjunto preto saia cropped'],
            ['Camisa Branca Manga Bufante', 'camisas-femininas', 'camisa-branca-fem.png', 119.90, 0, 20, $t, ['Algodão leve', 'Manga com amarração', 'Abotoamento frontal'], 'camisa branca social bufante'],
            ['Calça Clochard Vermelha', 'calcas-femininas', 'camisa-branca-fem.png', 149.90, 25, 9, ['GG', 'XG', 'XGG'], ['Alfaiataria', 'Cintura alta', 'Faixa para amarrar'], 'calca vermelha clochard alfaiataria'],
            ['Calça Jeans Wide Leg', 'calcas-femininas', 'jeans-wide.png', 169.90, 0, 18, $t, ['Jeans com elastano', 'Cintura alta', 'Perna ampla'], 'calca jeans wide pantalona'],
            ['Calça Jeans Escura com Cinto', 'calcas-femininas', 'blusa-gola-alta.png', 159.90, 0, 14, $t, ['Jeans escuro', 'Cintura alta', 'Acompanha cinto'], 'calca jeans escura skinny'],
            ['Bermuda de Alfaiataria Preta', 'bermudas-femininas', 'bermuda-preta.png', 99.90, 0, 16, $t, ['Alfaiataria', 'Bolsos faca', 'Comprimento acima do joelho'], 'bermuda preta social'],
            ['Short Branco de Cintura Alta', 'bermudas-femininas', 'look-branco.png', 89.90, 30, 13, ['GG', 'XG'], ['Sarja com elastano', 'Cintura alta'], 'short branco verao'],
            ['Blusa Gola Alta Branca', 'blusas-femininas', 'blusa-gola-alta.png', 79.90, 0, 25, $t, ['Tricô leve', 'Gola alta', 'Manga longa'], 'blusa branca gola alta inverno'],
            ['Cropped Branco Regata', 'blusas-femininas', 'look-branco.png', 59.90, 0, 22, $t, ['Malha canelada', 'Gola alta', 'Sem mangas'], 'cropped branco regata blusa'],
            ['Conjunto Blazer e Calça Sarja', 'conjuntos-masculinos', 'look-blazer.png', 399.90, 10, 6, ['XG', 'XGG', 'XLG'], ['Blazer leve listrado', 'Calça de sarja com punho', 'Modelagem confortável'], 'conjunto blazer social masculino'],
            ['Camisa Social Branca Gola Padre', 'camisas-masculinas', 'look-blazer.png', 129.90, 0, 12, $t, ['Algodão', 'Gola padre', 'Manga longa'], 'camisa branca social masculina'],
            ['Camiseta Raglan Preta e Branca', 'camisas-masculinas', 'camiseta-raglan.png', 69.90, 0, 30, $t, ['100% algodão', 'Manga raglan', 'Estampa pequena no peito'], 'camiseta raglan basica'],
            ['Camisa Estampada Folhagem', 'camisas-masculinas', 'bermuda-linho.png', 109.90, 15, 10, ['GG', 'XG', 'XGG'], ['Viscose', 'Manga curta', 'Estampa de folhas'], 'camisa estampada azul praia'],
            ['Bermuda de Linho Branca', 'bermudas-masculinas', 'bermuda-linho.png', 119.90, 0, 14, $t, ['Linho misto', 'Cós com elástico', 'Bolsos laterais'], 'bermuda linho branca verao'],
            ['Calça Chino Caramelo', 'calcas-masculinas', 'look-blazer.png', 159.90, 0, 11, $t, ['Sarja com elastano', 'Punho na barra'], 'calca sarja chino caramelo'],
            ['Calça Jeans Reta Masculina', 'calcas-masculinas', 'jeans-masc.png', 179.90, 20, 17, $t, ['100% algodão', 'Modelagem reta e ampla', 'Cinco bolsos'], 'calca jeans masculina larga'],
            ['Moletom Cinza Mescla', 'blusas-masculinas', 'moletom-cinza.png', 139.90, 0, 21, $t, ['Moletom flanelado', 'Gola redonda', 'Punhos canelados'], 'blusa moletom cinza inverno'],
        ];

        // As últimas cadastradas aparecem em "Novidades": fotos variadas, feminino e masculino.
        $novidades = [
            'Moletom Cinza Mescla', 'Vestido Longo Vinho', 'Camiseta Raglan Preta e Branca', 'Vestido Midi Preto de Alças',
            'Calça Jeans Wide Leg', 'Conjunto Blazer e Calça Sarja', 'Blusa Gola Alta Branca', 'Vestido Longo Rosa',
        ];
        usort($lista, fn (array $a, array $b) => (int) array_search($a[0], [null, ...$novidades]) <=> (int) array_search($b[0], [null, ...$novidades]));

        foreach ($lista as [$nome, $categoria, $foto, $preco, $desconto, $estoque, $tamanhos, $descricao, $palavras]) {
            $this->copiar($foto, 'roupas');

            Roupa::updateOrCreate(['slug' => Str::slug($nome)], [
                'categoria_id' => $categorias[$categoria]->id,
                'nome' => $nome,
                'preco' => (int) round($preco * 100),
                'desconto' => $desconto,
                'quantidade' => $estoque,
                'tamanhos' => $tamanhos,
                'descricao' => $descricao,
                'palavras_chave' => $palavras,
                'imagens' => ["roupas/{$foto}"],
            ]);
        }
    }

    private function copiar(string $arquivo, string $pasta): void
    {
        Storage::disk('public')->put("{$pasta}/{$arquivo}", file_get_contents(__DIR__."/imagens/{$arquivo}"));
    }
}
