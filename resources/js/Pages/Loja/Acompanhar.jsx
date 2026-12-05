import { useForm } from '@inertiajs/react';
import Campo from '../../Components/Campo';
import LojaLayout from '../../Layouts/LojaLayout';

export default function Acompanhar() {
    const form = useForm({ codigo: '', email: '' });

    function enviar(e) {
        e.preventDefault();
        form.post('/acompanhar');
    }

    return (
        <LojaLayout titulo="Acompanhar pedido">
            <div className="container-loja max-w-md py-12">
                <h1 className="titulo mb-6 text-center">Acompanhar pedido</h1>
                <form onSubmit={enviar} className="cartao space-y-4">
                    <Campo rotulo="Código do pedido" value={form.data.codigo} onChange={(e) => form.setData('codigo', e.target.value)} erro={form.errors.codigo} placeholder="LJ-XXXXXXXXXXXX" maxLength={20} required />
                    <Campo rotulo="E-mail usado no pedido" type="email" value={form.data.email} onChange={(e) => form.setData('email', e.target.value)} erro={form.errors.email} required />
                    <button type="submit" className="btn-primario w-full" disabled={form.processing}>
                        Consultar
                    </button>
                </form>
            </div>
        </LojaLayout>
    );
}
