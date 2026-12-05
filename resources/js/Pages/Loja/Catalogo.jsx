import { Link, router, usePage } from '@inertiajs/react';
import { SlidersHorizontal } from 'lucide-react';
import { useState } from 'react';
import Campo from '../../Components/Campo';
import { GradeProdutos } from '../../Components/CartaoProduto';
import Paginacao from '../../Components/Paginacao';
import LojaLayout from '../../Layouts/LojaLayout';
import { GENEROS } from '../../lib/format';

export default function Catalogo({ roupas, filtros, tamanhos }) {
    const { categorias } = usePage().props;
    const [aberto, setAberto] = useState(false);
    const categoria = categorias.find((c) => c.slug === filtros.categoria);

    const titulo = filtros.busca
        ? `Resultados para “${filtros.busca}”`
        : categoria
          ? `${categoria.nome} · ${GENEROS[categoria.genero]}`
          : filtros.genero
            ? GENEROS[filtros.genero]
            : filtros.promocao
              ? 'Promoções'
              : 'Todas as peças';

    function filtrar(campo, valor) {
        const novos = { ...filtros, [campo]: valor };
        if (campo === 'genero') delete novos.categoria;
        Object.keys(novos).forEach((chave) => !novos[chave] && delete novos[chave]);
        router.get('/produtos', novos, { preserveState: true, preserveScroll: true });
    }

    const visiveis = categorias.filter((c) => !filtros.genero || c.genero === filtros.genero);

    return (
        <LojaLayout titulo={titulo}>
            <div className="container-loja py-8">
                <h1 className="titulo break-words">{titulo}</h1>
                <p className="mt-1 text-sm text-ink/60">
                    {roupas.total} {roupas.total === 1 ? 'peça' : 'peças'}
                </p>

                <div className="mt-6 flex gap-3 md:hidden">
                    <button type="button" className="btn-secundario flex-1" onClick={() => setAberto(!aberto)} aria-expanded={aberto}>
                        <SlidersHorizontal size={16} /> Filtrar e ordenar
                    </button>
                </div>

                <div className={`mt-4 grid-cols-2 items-end gap-3 border-y border-ink/10 py-4 md:mt-6 md:grid md:grid-cols-5 ${aberto ? 'grid' : 'hidden'}`}>
                    <Campo rotulo="Departamento" como="select" value={filtros.genero ?? ''} onChange={(e) => filtrar('genero', e.target.value)}>
                        <option value="">Todos</option>
                        {Object.entries(GENEROS).map(([valor, nome]) => (
                            <option key={valor} value={valor}>
                                {nome}
                            </option>
                        ))}
                    </Campo>
                    <Campo rotulo="Categoria" como="select" value={filtros.categoria ?? ''} onChange={(e) => filtrar('categoria', e.target.value)}>
                        <option value="">Todas</option>
                        {visiveis.map((c) => (
                            <option key={c.id} value={c.slug}>
                                {c.nome}
                                {!filtros.genero && ` (${GENEROS[c.genero]})`}
                            </option>
                        ))}
                    </Campo>
                    <Campo rotulo="Tamanho" como="select" value={filtros.tamanho ?? ''} onChange={(e) => filtrar('tamanho', e.target.value)}>
                        <option value="">Todos</option>
                        {tamanhos.map((t) => (
                            <option key={t}>{t}</option>
                        ))}
                    </Campo>
                    <Campo rotulo="Ordenar por" como="select" value={filtros.ordem ?? 'recentes'} onChange={(e) => filtrar('ordem', e.target.value)}>
                        <option value="recentes">Mais recentes</option>
                        <option value="menor_preco">Menor preço</option>
                        <option value="maior_preco">Maior preço</option>
                        <option value="nome">Nome</option>
                    </Campo>
                    <Link href="/produtos" className="btn-secundario col-span-2 md:col-span-1">
                        Limpar filtros
                    </Link>
                </div>

                <div className="mt-8">
                    {roupas.data.length > 0 ? (
                        <GradeProdutos roupas={roupas.data} />
                    ) : (
                        <p className="py-16 text-center">Nenhuma peça encontrada com esses filtros.</p>
                    )}
                    <Paginacao pagina={roupas} />
                </div>
            </div>
        </LojaLayout>
    );
}
