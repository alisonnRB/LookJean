import AdminLayout from '../../Layouts/AdminLayout';
import { GENEROS, reais } from '../../lib/format';

export default function Vendas({ pedidos, arrecadado, itensVendidos, estoque, porCategoria }) {
    const numeros = [
        ['Total simulado', reais(arrecadado)],
        ['Pedidos', pedidos],
        ['Itens vendidos', itensVendidos],
        ['Peças em estoque', estoque],
    ];
    const maior = Math.max(1, ...porCategoria.map((c) => Number(c.itens)));

    return (
        <AdminLayout titulo="Vendas">
            <dl className="grid max-w-5xl grid-cols-2 gap-4 xl:grid-cols-4">
                {numeros.map(([rotulo, valor]) => (
                    <div key={rotulo} className="cartao">
                        <dt className="text-xs text-ink/55 uppercase">{rotulo}</dt>
                        <dd className="mt-1 text-2xl font-semibold">{valor}</dd>
                    </div>
                ))}
            </dl>
            <section className="cartao mt-6 max-w-5xl">
                <h2 className="mb-4 font-display text-xl font-semibold">Itens vendidos por categoria</h2>
                {porCategoria.length === 0 ? (
                    <p className="text-sm">Ainda não há vendas simuladas.</p>
                ) : (
                    <ul className="space-y-3">
                        {porCategoria.map((c) => (
                            <li key={`${c.genero}-${c.nome}`} className="text-sm">
                                <div className="mb-1 flex justify-between">
                                    <span>
                                        {c.nome} · {GENEROS[c.genero]}
                                    </span>
                                    <span>{c.itens}</span>
                                </div>
                                <svg className="block h-2 w-full bg-sand" preserveAspectRatio="none" aria-hidden="true">
                                    <rect className="fill-steel" height="100%" width={`${(Number(c.itens) / maior) * 100}%`} />
                                </svg>
                            </li>
                        ))}
                    </ul>
                )}
            </section>
        </AdminLayout>
    );
}
