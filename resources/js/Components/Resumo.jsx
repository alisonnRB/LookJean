import { reais } from '../lib/format';

export default function Resumo({ resumo, children }) {
    const falta = resumo.frete_gratis_a_partir - resumo.subtotal;

    return (
        <aside className="cartao h-fit space-y-3 lg:sticky lg:top-24">
            <h2 className="font-display text-xl font-semibold">Resumo</h2>
            <dl className="space-y-2 text-sm">
                <div className="flex justify-between">
                    <dt>Subtotal</dt>
                    <dd>{reais(resumo.subtotal)}</dd>
                </div>
                <div className="flex justify-between">
                    <dt>Frete (fictício)</dt>
                    <dd>{resumo.frete === null ? (falta <= 0 ? 'Grátis' : 'informe o CEP') : resumo.frete === 0 ? 'Grátis' : reais(resumo.frete)}</dd>
                </div>
                <div className="flex justify-between border-t border-ink/10 pt-3 text-base font-semibold">
                    <dt>Total</dt>
                    <dd className="text-ok">{reais(resumo.total)}</dd>
                </div>
            </dl>
            {falta > 0 && <p className="bg-rose-soft p-2 text-xs">Faltam {reais(falta)} para o frete grátis.</p>}
            {children}
        </aside>
    );
}
