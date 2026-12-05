import { Link, usePage } from '@inertiajs/react';
import { ChevronLeft, ChevronRight } from 'lucide-react';
import { useState } from 'react';
import { GradeProdutos } from '../../Components/CartaoProduto';
import LojaLayout from '../../Layouts/LojaLayout';
import { GENEROS } from '../../lib/format';

/** Sem rolagem automática: quem navega escolhe quando trocar. */
function Destaques({ destaques }) {
    const [atual, setAtual] = useState(0);
    if (destaques.length === 0) return null;

    const destaque = destaques[atual % destaques.length];
    const mover = (passo) => setAtual((atual + passo + destaques.length) % destaques.length);

    return (
        <section aria-label="Destaques" className="relative">
            <Link href={destaque.link} className="block">
                {/* No celular o corte é central, onde fica o texto do banner. */}
                <img src={destaque.imagem_url} alt={destaque.titulo} className="aspect-[5/4] w-full object-cover sm:aspect-[1920/813]" />
            </Link>
            {destaques.length > 1 && (
                <>
                    <button type="button" onClick={() => mover(-1)} className="absolute top-1/2 left-2 -translate-y-1/2 bg-white/80 p-2" aria-label="Destaque anterior">
                        <ChevronLeft />
                    </button>
                    <button type="button" onClick={() => mover(1)} className="absolute top-1/2 right-2 -translate-y-1/2 bg-white/80 p-2" aria-label="Próximo destaque">
                        <ChevronRight />
                    </button>
                </>
            )}
        </section>
    );
}

function Titulo({ children, sub }) {
    return (
        <div className="mb-8 text-center sm:mb-12">
            <h2 className="font-display text-3xl font-semibold sm:text-5xl">{children}</h2>
            <span className="mx-auto mt-3 block h-0.5 w-16 bg-ink" />
            {sub && <p className="mt-3 text-sm">{sub}</p>}
        </div>
    );
}

function CardCategoria({ categoria, className = '' }) {
    return (
        <Link
            href={`/produtos?categoria=${categoria.slug}`}
            className={`group relative block overflow-hidden rounded-2xl bg-sand shadow-lg ${className}`}
        >
            <img
                src={categoria.imagem_url ?? undefined}
                alt=""
                loading="lazy"
                className="absolute inset-0 h-full w-full object-contain object-bottom pt-4 transition duration-500 group-hover:scale-105"
            />
            <span className="absolute inset-x-0 bottom-0 bg-black/55 px-2 py-3 text-center text-sm font-semibold tracking-wide text-white uppercase sm:text-lg">
                {categoria.nome}
            </span>
        </Link>
    );
}

function Departamento({ genero, fundo, inverter }) {
    const categorias = usePage().props.categorias.filter((c) => c.genero === genero);

    return (
        <section className={`${fundo} py-12 sm:py-20`}>
            <div className="container-loja max-w-6xl">
                <Titulo>{GENEROS[genero]}</Titulo>
                <div className="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                    {categorias.map((categoria) => (
                        <CardCategoria
                            key={categoria.id}
                            categoria={categoria}
                            className={
                                categoria.destaque
                                    ? `col-span-2 aspect-square lg:row-span-2 lg:row-start-1 lg:aspect-auto ${inverter ? 'lg:col-start-1' : 'lg:col-start-3'}`
                                    : 'aspect-[2/3]'
                            }
                        />
                    ))}
                </div>
            </div>
        </section>
    );
}

export default function Home({ destaques, novidades, promocoes }) {
    return (
        <LojaLayout>
            <h1 className="sr-only">LookJeans, moda plus size do GG ao XLG</h1>
            <Destaques destaques={destaques} />
            <Departamento genero="feminino" fundo="bg-rose" />
            <Departamento genero="masculino" fundo="bg-steel" inverter />
            {promocoes.length > 0 && (
                <section className="container-loja py-12 sm:py-20">
                    <Titulo sub="Do GG ao XLG com desconto">Promoções</Titulo>
                    <GradeProdutos roupas={promocoes} />
                </section>
            )}
            <section className="container-loja pt-4 sm:pt-8">
                <Titulo>Novidades</Titulo>
                <GradeProdutos roupas={novidades} />
                <div className="mt-10 text-center">
                    <Link href="/produtos" className="btn-primario">
                        Ver todas as peças
                    </Link>
                </div>
            </section>
        </LojaLayout>
    );
}
