import { Link, router, usePage } from '@inertiajs/react';
import { Minus, Plus, Trash2 } from 'lucide-react';
import Resumo from '../../Components/Resumo';
import LojaLayout from '../../Layouts/LojaLayout';
import { reais } from '../../lib/format';

function Item({ item }) {
    const { roupa, tamanho, quantidade } = item;
    const dados = { id: roupa.id, tamanho };
    const mudar = (nova) => router.patch('/carrinho', { ...dados, quantidade: nova }, { preserveScroll: true });

    return (
        <li className="flex gap-4 border border-ink/10 bg-white p-3">
            <Link href={`/produtos/${roupa.slug}`} className="h-28 w-20 shrink-0 bg-sand sm:h-32 sm:w-24">
                <img src={roupa.imagens_urls[0]} alt={roupa.nome} className="h-full w-full object-contain object-bottom" />
            </Link>
            <div className="flex min-w-0 flex-1 flex-col justify-between gap-2">
                <div className="flex flex-wrap justify-between gap-x-4">
                    <div>
                        <h2 className="text-sm font-semibold">{roupa.nome}</h2>
                        <p className="text-xs text-ink/55">Tamanho {tamanho}</p>
                    </div>
                    <p className="text-sm font-semibold text-ok">{reais(item.total)}</p>
                </div>
                <div className="flex items-center justify-between">
                    <div className="flex items-center border border-ink/20">
                        <button type="button" className="p-2.5 disabled:opacity-30" disabled={quantidade <= 1} onClick={() => mudar(quantidade - 1)} aria-label="Diminuir quantidade">
                            <Minus size={14} />
                        </button>
                        <span className="w-8 text-center text-sm">{quantidade}</span>
                        <button type="button" className="p-2.5 disabled:opacity-30" disabled={quantidade >= 10} onClick={() => mudar(quantidade + 1)} aria-label="Aumentar quantidade">
                            <Plus size={14} />
                        </button>
                    </div>
                    <button type="button" className="flex items-center gap-1 p-2 text-xs text-ink/60 hover:text-wine" onClick={() => router.delete('/carrinho', { data: dados, preserveScroll: true })}>
                        <Trash2 size={14} /> Remover
                    </button>
                </div>
            </div>
        </li>
    );
}

export default function Carrinho({ itens, resumo }) {
    const { errors } = usePage().props;

    return (
        <LojaLayout titulo="Carrinho">
            <div className="container-loja py-8">
                <h1 className="titulo mb-6">Carrinho</h1>
                {itens.length === 0 ? (
                    <div className="py-16 text-center">
                        <p className="mb-6">Seu carrinho está vazio.</p>
                        <Link href="/produtos" className="btn-primario">
                            Ver peças
                        </Link>
                    </div>
                ) : (
                    <div className="grid gap-6 lg:grid-cols-[1fr_20rem]">
                        <div>
                            {Object.keys(errors).length > 0 && (
                                <p role="alert" className="mb-3 bg-rose-soft p-3 text-sm text-wine">
                                    {Object.values(errors)[0]}
                                </p>
                            )}
                            <ul className="space-y-3">
                                {itens.map((item) => (
                                    <Item key={`${item.roupa.id}-${item.tamanho}`} item={item} />
                                ))}
                            </ul>
                        </div>
                        <Resumo resumo={resumo}>
                            <Link href="/checkout" className="btn-primario w-full">
                                Finalizar pedido
                            </Link>
                            <Link href="/produtos" className="btn-secundario w-full">
                                Continuar comprando
                            </Link>
                        </Resumo>
                    </div>
                )}
            </div>
        </LojaLayout>
    );
}
