import { Link, useForm } from '@inertiajs/react';
import Campo from '../../Components/Campo';
import Paginacao from '../../Components/Paginacao';
import AdminLayout from '../../Layouts/AdminLayout';
import { PAGAMENTOS, STATUS, data, reais } from '../../lib/format';

function Pedido({ pedido }) {
    const form = useForm({ status: pedido.status, codigo_rastreio: pedido.codigo_rastreio ?? '' });

    function enviar(e) {
        e.preventDefault();
        form.patch(`/admin/pedidos/${pedido.id}`, { preserveScroll: true });
    }

    return (
        <li className="border border-ink/10 bg-white">
            <details>
                <summary className="flex flex-wrap items-center justify-between gap-2 p-4 text-sm">
                    <span className="font-semibold">
                        {pedido.nome} {pedido.sobrenome}
                    </span>
                    <span className="font-mono text-xs text-ink/55">{pedido.codigo}</span>
                    <span>{data(pedido.created_at)}</span>
                    <span>{reais(pedido.total)}</span>
                    <span className={pedido.status === 'cancelado' ? 'text-wine' : 'text-ok'}>{STATUS[pedido.status]}</span>
                </summary>
                <div className="grid gap-5 border-t border-ink/10 p-4 text-sm md:grid-cols-2">
                    <div className="space-y-3">
                        <ul className="space-y-1">
                            {pedido.itens.map((i) => (
                                <li key={i.id} className="flex justify-between gap-3">
                                    <span>
                                        {i.quantidade}× {i.nome} ({i.tamanho})
                                    </span>
                                    <span className="shrink-0">{reais(i.preco * i.quantidade)}</span>
                                </li>
                            ))}
                        </ul>
                        <p className="text-ink/65">
                            Frete {reais(pedido.frete)} · {PAGAMENTOS[pedido.forma_pagamento]} (simulado)
                        </p>
                        <address className="break-words text-ink/65 not-italic">
                            {pedido.email} · {pedido.telefone}
                            <br />
                            {pedido.endereco}, {pedido.numero} {pedido.complemento}
                            <br />
                            {pedido.bairro}, {pedido.cidade} · {pedido.cep}
                        </address>
                    </div>
                    <form onSubmit={enviar} className="space-y-3">
                        <Campo rotulo="Situação" como="select" value={form.data.status} onChange={(e) => form.setData('status', e.target.value)} erro={form.errors.status}>
                            {Object.entries(STATUS).map(([valor, nome]) => (
                                <option key={valor} value={valor}>
                                    {nome}
                                </option>
                            ))}
                        </Campo>
                        <Campo rotulo="Código de rastreio" value={form.data.codigo_rastreio} onChange={(e) => form.setData('codigo_rastreio', e.target.value)} erro={form.errors.codigo_rastreio} maxLength={40} />
                        <button type="submit" className="btn-primario w-full" disabled={form.processing}>
                            Salvar
                        </button>
                    </form>
                </div>
            </details>
        </li>
    );
}

export default function Pedidos({ pedidos, status }) {
    const abas = [[null, 'Todos'], ...Object.entries(STATUS)];

    return (
        <AdminLayout titulo="Pedidos">
            <nav className="mb-5 flex flex-wrap gap-2" aria-label="Filtrar por situação">
                {abas.map(([valor, nome]) => (
                    <Link
                        key={nome}
                        href={valor ? `/admin/pedidos?status=${valor}` : '/admin/pedidos'}
                        className={status === valor ? 'btn-primario px-4' : 'btn-secundario px-4'}
                    >
                        {nome}
                    </Link>
                ))}
            </nav>
            {pedidos.data.length === 0 ? (
                <p>Nenhum pedido por aqui.</p>
            ) : (
                <ul className="space-y-2">
                    {pedidos.data.map((pedido) => (
                        <Pedido key={pedido.id} pedido={pedido} />
                    ))}
                </ul>
            )}
            <Paginacao pagina={pedidos} />
        </AdminLayout>
    );
}
