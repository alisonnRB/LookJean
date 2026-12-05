import { Link } from '@inertiajs/react';
import { CircleCheck } from 'lucide-react';
import LojaLayout from '../../Layouts/LojaLayout';
import { PAGAMENTOS, STATUS, data, reais } from '../../lib/format';

export default function Pedido({ pedido }) {
    return (
        <LojaLayout titulo={`Pedido ${pedido.codigo}`}>
            <div className="container-loja max-w-3xl py-10">
                <div className="text-center">
                    <CircleCheck size={48} className="mx-auto mb-3 text-ok" />
                    <h1 className="titulo">Pedido {STATUS[pedido.status].toLowerCase()}</h1>
                    <p className="mt-2 text-sm">
                        Código <strong className="font-mono select-all">{pedido.codigo}</strong> · {data(pedido.created_at)}
                    </p>
                    <p className="mt-1 text-xs text-ink/60">Guarde o código: com ele e o e-mail você consulta o pedido. É uma demonstração, nada será entregue.</p>
                </div>

                <ul className="cartao mt-8 divide-y divide-ink/10">
                    {pedido.itens.map((item) => (
                        <li key={item.id} className="flex items-center gap-4 py-3">
                            <img src={item.imagem_url} alt="" className="h-20 w-16 bg-sand object-contain object-bottom" />
                            <div className="flex-1 text-sm">
                                <p className="font-semibold">{item.nome}</p>
                                <p className="text-xs text-ink/60">
                                    Tamanho {item.tamanho} · {item.quantidade} un.
                                </p>
                            </div>
                            <p className="text-sm">{reais(item.preco * item.quantidade)}</p>
                        </li>
                    ))}
                </ul>

                <div className="mt-4 grid gap-4 sm:grid-cols-2">
                    <div className="cartao text-sm">
                        <h2 className="mb-2 font-semibold">Entrega</h2>
                        <p>
                            {pedido.nome} {pedido.sobrenome}
                        </p>
                        <p>
                            {pedido.endereco}, {pedido.numero} {pedido.complemento}
                        </p>
                        <p>
                            {pedido.bairro}, {pedido.cidade} · {pedido.cep}
                        </p>
                        {pedido.codigo_rastreio && <p className="mt-2">Rastreio: {pedido.codigo_rastreio}</p>}
                    </div>
                    <dl className="cartao space-y-1 text-sm">
                        <div className="flex justify-between">
                            <dt>Pagamento</dt>
                            <dd>{PAGAMENTOS[pedido.forma_pagamento]} (simulado)</dd>
                        </div>
                        <div className="flex justify-between">
                            <dt>Subtotal</dt>
                            <dd>{reais(pedido.subtotal)}</dd>
                        </div>
                        <div className="flex justify-between">
                            <dt>Frete</dt>
                            <dd>{pedido.frete ? reais(pedido.frete) : 'Grátis'}</dd>
                        </div>
                        <div className="flex justify-between border-t border-ink/10 pt-2 font-semibold">
                            <dt>Total</dt>
                            <dd>{reais(pedido.total)}</dd>
                        </div>
                    </dl>
                </div>
                <div className="mt-8 text-center">
                    <Link href="/produtos" className="btn-primario">
                        Continuar comprando
                    </Link>
                </div>
            </div>
        </LojaLayout>
    );
}
