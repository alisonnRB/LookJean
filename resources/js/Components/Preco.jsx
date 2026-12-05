import { reais } from '../lib/format';

export default function Preco({ roupa, grande = false }) {
    return (
        <p className="flex flex-wrap items-baseline gap-x-2">
            <span className={grande ? 'text-3xl font-semibold' : 'text-sm font-semibold sm:text-base'}>{reais(roupa.preco_final)}</span>
            {roupa.desconto > 0 && (
                <s className={grande ? 'text-base text-ink/45' : 'text-xs text-ink/45'}>
                    <span className="sr-only">Preço anterior: </span>
                    {reais(roupa.preco)}
                </s>
            )}
        </p>
    );
}
