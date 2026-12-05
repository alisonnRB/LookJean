import { router, useForm } from '@inertiajs/react';
import { Barcode, CreditCard, QrCode } from 'lucide-react';
import Campo from '../../Components/Campo';
import Resumo from '../../Components/Resumo';
import LojaLayout from '../../Layouts/LojaLayout';
import { PAGAMENTOS, reais } from '../../lib/format';

const FICTICIO = {
    nome: 'Maria',
    sobrenome: 'de Teste',
    email: 'maria@example.com',
    telefone: '(00) 90000-0000',
    cep: '01000-000',
    endereco: 'Rua da Demonstração',
    numero: '100',
    complemento: '',
    bairro: 'Centro',
    cidade: 'Cidade Exemplo',
};

const ICONES = { pix: QrCode, boleto: Barcode, cartao: CreditCard };

export default function Checkout({ itens, resumo }) {
    const form = useForm({ ...Object.fromEntries(Object.keys(FICTICIO).map((k) => [k, ''])), forma_pagamento: 'pix' });

    const campo = (nome, rotulo, extra = {}) => (
        <Campo rotulo={rotulo} value={form.data[nome]} onChange={(e) => form.setData(nome, e.target.value)} erro={form.errors[nome]} {...extra} />
    );

    function calcularFrete(cep) {
        if (/^\d{5}-?\d{3}$/.test(cep)) {
            router.get('/checkout', { cep }, { only: ['resumo'], preserveState: true, preserveScroll: true, replace: true });
        }
    }

    function preencher() {
        form.setData({ ...FICTICIO, forma_pagamento: form.data.forma_pagamento });
        form.clearErrors();
        calcularFrete(FICTICIO.cep);
    }

    function enviar(e) {
        e.preventDefault();
        form.post('/checkout');
    }

    return (
        <LojaLayout titulo="Finalizar pedido">
            <div className="container-loja py-8">
                <h1 className="titulo mb-2">Finalizar pedido</h1>
                <div className="mb-6 flex flex-wrap items-center justify-between gap-3 bg-rose-soft p-4 text-sm">
                    <p>
                        <strong>Checkout simulado.</strong> Não informe dados pessoais verdadeiros.
                    </p>
                    <button type="button" className="btn-secundario" onClick={preencher}>
                        Preencher com dados fictícios
                    </button>
                </div>
                <form onSubmit={enviar} className="grid gap-6 lg:grid-cols-[1fr_20rem]">
                    <div className="space-y-6">
                        {form.errors.carrinho && (
                            <p role="alert" className="bg-rose-soft p-3 text-sm text-wine">
                                {form.errors.carrinho}
                            </p>
                        )}
                        <fieldset className="cartao">
                            <legend className="sr-only">Contato</legend>
                            <h2 className="mb-4 font-display text-xl font-semibold">Dados de contato</h2>
                            <div className="grid gap-3 sm:grid-cols-2">
                                {campo('nome', 'Nome', { required: true, maxLength: 60 })}
                                {campo('sobrenome', 'Sobrenome', { required: true, maxLength: 80 })}
                                {campo('email', 'E-mail', { required: true, type: 'email', maxLength: 120 })}
                                {campo('telefone', 'Telefone com DDD', { required: true, type: 'tel', maxLength: 20 })}
                            </div>
                        </fieldset>
                        <fieldset className="cartao">
                            <legend className="sr-only">Entrega</legend>
                            <h2 className="mb-4 font-display text-xl font-semibold">Entrega</h2>
                            <div className="grid gap-3 sm:grid-cols-2">
                                {campo('cep', 'CEP', { required: true, inputMode: 'numeric', maxLength: 9, onBlur: (e) => calcularFrete(e.target.value) })}
                                {campo('cidade', 'Cidade', { required: true, maxLength: 80 })}
                                {campo('endereco', 'Endereço', { required: true, maxLength: 150, className: 'sm:col-span-2' })}
                                {campo('numero', 'Número', { required: true, maxLength: 20 })}
                                {campo('complemento', 'Complemento (opcional)', { maxLength: 80 })}
                                {campo('bairro', 'Bairro', { required: true, maxLength: 80, className: 'sm:col-span-2' })}
                            </div>
                        </fieldset>
                        <fieldset className="cartao">
                            <legend className="sr-only">Pagamento</legend>
                            <h2 className="mb-1 font-display text-xl font-semibold">Forma de pagamento</h2>
                            <p className="mb-4 text-xs text-ink/60">Apenas ilustrativo: nenhum dado bancário ou de cartão é pedido.</p>
                            <div className="grid gap-3 sm:grid-cols-3">
                                {Object.entries(PAGAMENTOS).map(([valor, nome]) => {
                                    const Icone = ICONES[valor];
                                    return (
                                        <label
                                            key={valor}
                                            className="flex cursor-pointer items-center gap-3 border border-ink/20 p-3 text-sm has-checked:border-ink has-checked:bg-sand has-focus-visible:outline-2 has-focus-visible:outline-wine"
                                        >
                                            <input
                                                type="radio"
                                                name="forma_pagamento"
                                                className="sr-only"
                                                checked={form.data.forma_pagamento === valor}
                                                onChange={() => form.setData('forma_pagamento', valor)}
                                            />
                                            <Icone size={20} /> {nome}
                                        </label>
                                    );
                                })}
                            </div>
                        </fieldset>
                    </div>
                    <Resumo resumo={resumo}>
                        <ul className="space-y-1 text-xs text-ink/60">
                            {itens.map((i) => (
                                <li key={`${i.roupa.id}-${i.tamanho}`} className="flex justify-between gap-3">
                                    <span>
                                        {i.quantidade}× {i.roupa.nome} ({i.tamanho})
                                    </span>
                                    <span className="shrink-0">{reais(i.total)}</span>
                                </li>
                            ))}
                        </ul>
                        <button type="submit" className="btn-primario w-full" disabled={form.processing}>
                            Simular compra
                        </button>
                    </Resumo>
                </form>
            </div>
        </LojaLayout>
    );
}
