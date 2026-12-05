import { useForm, usePage } from '@inertiajs/react';
import Campo from '../../Components/Campo';
import AdminLayout from '../../Layouts/AdminLayout';

const CAMPOS = [
    ['telefone', 'Telefone', 'tel'],
    ['whatsapp', 'WhatsApp', 'tel'],
    ['instagram', 'Instagram (endereço https)', 'url'],
    ['facebook', 'Facebook (endereço https)', 'url'],
    ['email', 'E-mail', 'email'],
];

export default function Midias() {
    const { midias } = usePage().props;
    const form = useForm(Object.fromEntries(CAMPOS.map(([nome]) => [nome, midias?.[nome] ?? ''])));

    function enviar(e) {
        e.preventDefault();
        form.put('/admin/midias', { preserveScroll: true });
    }

    return (
        <AdminLayout titulo="Mídias">
            <form onSubmit={enviar} className="cartao max-w-lg space-y-4">
                {CAMPOS.map(([nome, rotulo, tipo]) => (
                    <Campo key={nome} rotulo={rotulo} type={tipo} value={form.data[nome]} onChange={(e) => form.setData(nome, e.target.value)} erro={form.errors[nome]} />
                ))}
                <button type="submit" className="btn-primario w-full" disabled={form.processing}>
                    Salvar
                </button>
            </form>
        </AdminLayout>
    );
}
