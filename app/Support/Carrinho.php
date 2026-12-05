<?php

namespace App\Support;

use App\Models\Roupa;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * Carrinho guardado na sessão. Só guarda id, tamanho e quantidade:
 * preço e frete são sempre calculados no servidor.
 */
class Carrinho
{
    private const CHAVE = 'carrinho';

    public const MAX_POR_ITEM = 10;

    private const MAX_LINHAS = 30;

    private const FRETE_GRATIS_A_PARTIR = 29900;

    public function definir(Roupa $roupa, string $tamanho, int $quantidade): void
    {
        if (! in_array($tamanho, $roupa->tamanhos, true)) {
            throw ValidationException::withMessages(['tamanho' => 'Tamanho indisponível para esta peça.']);
        }

        $itens = $this->bruto();
        $chave = "{$roupa->id}:{$tamanho}";

        if (! isset($itens[$chave]) && count($itens) >= self::MAX_LINHAS) {
            throw ValidationException::withMessages(['quantidade' => 'O carrinho está cheio.']);
        }

        // O estoque é por peça, então soma os outros tamanhos já no carrinho.
        $outros = collect($itens)->except($chave)->where('id', $roupa->id)->sum('quantidade');

        if ($quantidade > self::MAX_POR_ITEM || $quantidade + $outros > $roupa->quantidade) {
            throw ValidationException::withMessages(['quantidade' => 'Quantidade indisponível no estoque.']);
        }

        $itens[$chave] = ['id' => $roupa->id, 'tamanho' => $tamanho, 'quantidade' => $quantidade];
        session()->put(self::CHAVE, $itens);
    }

    public function quantidadeDe(int $id, string $tamanho): int
    {
        return $this->bruto()["{$id}:{$tamanho}"]['quantidade'] ?? 0;
    }

    public function remover(int $id, string $tamanho): void
    {
        session()->forget(self::CHAVE.".{$id}:{$tamanho}");
    }

    public function limpar(): void
    {
        session()->forget(self::CHAVE);
    }

    public function contar(): int
    {
        return (int) collect($this->bruto())->sum('quantidade');
    }

    /** @return Collection<int, array{roupa: Roupa, tamanho: string, quantidade: int, total: int}> */
    public function itens(): Collection
    {
        $linhas = collect($this->bruto());
        $roupas = Roupa::with('categoria')->findMany($linhas->pluck('id'))->keyBy('id');

        return $linhas
            ->filter(fn (array $linha) => $roupas->has($linha['id']))
            ->map(fn (array $linha) => [
                'roupa' => $roupas[$linha['id']],
                'tamanho' => $linha['tamanho'],
                'quantidade' => $linha['quantidade'],
                'total' => $roupas[$linha['id']]->preco_final * $linha['quantidade'],
            ])
            ->values();
    }

    /** @return array{subtotal: int, frete: ?int, total: int, frete_gratis_a_partir: int} */
    public function resumo(?string $cep = null): array
    {
        $subtotal = (int) $this->itens()->sum('total');
        $frete = $cep ? $this->frete($cep, $subtotal) : null;

        return [
            'subtotal' => $subtotal,
            'frete' => $frete,
            'total' => $subtotal + ($frete ?? 0),
            'frete_gratis_a_partir' => self::FRETE_GRATIS_A_PARTIR,
        ];
    }

    /** Frete fictício, calculado pela primeira faixa do CEP. */
    public function frete(string $cep, int $subtotal): int
    {
        if ($subtotal >= self::FRETE_GRATIS_A_PARTIR) {
            return 0;
        }

        return 1490 + ((int) substr(preg_replace('/\D/', '', $cep), 0, 1)) * 150;
    }

    private function bruto(): array
    {
        return session()->get(self::CHAVE, []);
    }
}
