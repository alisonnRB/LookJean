import { Link } from '@inertiajs/react';
import Preco from './Preco';

export default function CartaoProduto({ roupa }) {
    return (
        <Link href={`/produtos/${roupa.slug}`} className="group block">
            <div className="relative aspect-[3/4] overflow-hidden bg-sand">
                <img
                    src={roupa.imagens_urls[0]}
                    alt={roupa.nome}
                    loading="lazy"
                    className="h-full w-full object-contain object-bottom pt-3 transition duration-500 group-hover:scale-105"
                />
                {roupa.desconto > 0 && <span className="absolute top-2 left-2 bg-wine px-2 py-1 text-xs font-semibold text-white">-{roupa.desconto}%</span>}
            </div>
            <div className="pt-3">
                <h3 className="text-xs leading-snug font-medium sm:text-sm">{roupa.nome}</h3>
                <p className="mb-1 text-[11px] text-ink/50">{roupa.tamanhos.join(' · ')}</p>
                <Preco roupa={roupa} />
            </div>
        </Link>
    );
}

export function GradeProdutos({ roupas }) {
    return (
        <ul className="grid grid-cols-2 gap-x-3 gap-y-8 sm:gap-x-5 md:grid-cols-3 lg:grid-cols-4">
            {roupas.map((roupa) => (
                <li key={roupa.id}>
                    <CartaoProduto roupa={roupa} />
                </li>
            ))}
        </ul>
    );
}
