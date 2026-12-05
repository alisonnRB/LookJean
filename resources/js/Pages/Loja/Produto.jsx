import { Link, useForm, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { GradeProdutos } from '../../Components/CartaoProduto';
import Modal from '../../Components/Modal';
import Preco from '../../Components/Preco';
import LojaLayout from '../../Layouts/LojaLayout';
import { GENEROS } from '../../lib/format';

function Galeria({ roupa }) {
    const [atual, setAtual] = useState(0);

    return (
        <div>
            <div className="aspect-[3/4] max-h-[80vh] w-full bg-sand">
                <img src={roupa.imagens_urls[atual]} alt={roupa.nome} className="h-full w-full object-contain object-bottom pt-4" />
            </div>
            {roupa.imagens_urls.length > 1 && (
                <ul className="mt-3 grid grid-cols-5 gap-2">
                    {roupa.imagens_urls.map((url, i) => (
                        <li key={url}>
                            <button
                                type="button"
                                onClick={() => setAtual(i)}
                                className={`aspect-[3/4] w-full border bg-sand ${i === atual ? 'border-ink' : 'border-transparent'}`}
                                aria-label={`Ver foto ${i + 1}`}
                                aria-pressed={i === atual}
                            >
                                <img src={url} alt="" className="h-full w-full object-contain" />
                            </button>
                        </li>
                    ))}
                </ul>
            )}
        </div>
    );
}

function Comprar({ roupa, tamanhos }) {
    const { flash } = usePage().props;
    const form = useForm({ id: roupa.id, tamanho: '', quantidade: 1 });
    const [modal, setModal] = useState(false);
    const esgotado = roupa.quantidade === 0;

    useEffect(() => setModal(Boolean(flash.adicionado)), [flash]);

    function enviar(e) {
        e.preventDefault();
        if (!form.data.tamanho) {
            form.setError('tamanho', 'Escolha um tamanho.');
            return;
        }
        form.post('/carrinho', { preserveScroll: true });
    }

    return (
        <form onSubmit={enviar} className="space-y-5" noValidate>
            <fieldset>
                <legend className="mb-2 text-sm font-semibold uppercase">Tamanho</legend>
                <div className="flex flex-wrap gap-2">
                    {tamanhos.map((t) => (
                        <label key={t} className="relative">
                            <input
                                type="radio"
                                name="tamanho"
                                value={t}
                                className="peer sr-only"
                                disabled={!roupa.tamanhos.includes(t)}
                                checked={form.data.tamanho === t}
                                onChange={() => {
                                    form.setData('tamanho', t);
                                    form.clearErrors('tamanho');
                                }}
                            />
                            <span className="flex h-11 min-w-14 cursor-pointer items-center justify-center border border-ink/20 bg-white px-3 text-sm font-semibold peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-wine peer-disabled:cursor-not-allowed peer-disabled:text-ink/30 peer-disabled:line-through">
                                {t}
                            </span>
                        </label>
                    ))}
                </div>
                {form.errors.tamanho && <p className="mt-2 text-sm text-wine">{form.errors.tamanho}</p>}
            </fieldset>

            <Preco roupa={roupa} grande />

            <button type="submit" className="btn-primario w-full" disabled={esgotado || form.processing}>
                {esgotado ? 'Esgotado' : 'Adicionar ao carrinho'}
            </button>
            {form.errors.quantidade && <p className="text-sm text-wine">{form.errors.quantidade}</p>}
            {!esgotado && roupa.quantidade <= 6 && <p className="text-sm text-wine">Últimas {roupa.quantidade} unidades.</p>}

            <Modal aberto={modal} aoFechar={() => setModal(false)} titulo="Peça adicionada ao carrinho!">
                <div className="space-y-3">
                    <button type="button" className="btn-secundario w-full" onClick={() => setModal(false)}>
                        Continuar comprando
                    </button>
                    <Link href="/carrinho" className="btn-primario w-full">
                        Ir para o carrinho
                    </Link>
                </div>
            </Modal>
        </form>
    );
}

export default function Produto({ roupa, semelhantes, tamanhos }) {
    return (
        <LojaLayout titulo={roupa.nome}>
            <div className="container-loja py-6 sm:py-10">
                <nav aria-label="Navegação estrutural" className="mb-5 text-xs text-ink/60">
                    <Link href="/" className="hover:text-ink">
                        Início
                    </Link>
                    {' / '}
                    <Link href={`/produtos?genero=${roupa.categoria.genero}`} className="hover:text-ink">
                        {GENEROS[roupa.categoria.genero]}
                    </Link>
                    {' / '}
                    <Link href={`/produtos?categoria=${roupa.categoria.slug}`} className="hover:text-ink">
                        {roupa.categoria.nome}
                    </Link>
                </nav>
                <div className="grid gap-8 md:grid-cols-2 lg:gap-14">
                    <Galeria key={roupa.id} roupa={roupa} />
                    <div>
                        <h1 className="titulo mb-6">{roupa.nome}</h1>
                        <Comprar key={roupa.id} roupa={roupa} tamanhos={tamanhos} />
                        <h2 className="mt-8 mb-3 text-sm font-semibold uppercase">Descrição</h2>
                        <ul className="space-y-2 text-sm text-ink/75">
                            {roupa.descricao.map((linha) => (
                                <li key={linha} className="border-l-2 border-ink pl-3">
                                    {linha}
                                </li>
                            ))}
                        </ul>
                    </div>
                </div>
                {semelhantes.length > 0 && (
                    <section className="mt-16 border-t border-ink/10 pt-10">
                        <h2 className="titulo mb-6">Semelhantes</h2>
                        <GradeProdutos roupas={semelhantes} />
                    </section>
                )}
            </div>
        </LojaLayout>
    );
}
