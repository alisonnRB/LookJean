import { useForm, usePage } from '@inertiajs/react';
import { useState } from 'react';
import Campo from '../../Components/Campo';
import AdminLayout from '../../Layouts/AdminLayout';
import { GENEROS } from '../../lib/format';

function Categoria({ categoria }) {
    const form = useForm({ nome: categoria.nome, imagem: null });
    const [versao, setVersao] = useState(0);

    function enviar(e) {
        e.preventDefault();
        form.post(`/admin/categorias/${categoria.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                form.setData('imagem', null);
                setVersao((v) => v + 1);
            },
        });
    }

    return (
        <li>
            <form onSubmit={enviar} className="cartao space-y-3">
                <div className="aspect-[3/4] bg-sand">
                    {categoria.imagem_url && <img src={categoria.imagem_url} alt="" className="h-full w-full object-contain object-bottom" />}
                </div>
                <Campo rotulo="Nome" value={form.data.nome} onChange={(e) => form.setData('nome', e.target.value)} erro={form.errors.nome} maxLength={60} required />
                <Campo key={versao} rotulo="Trocar imagem" type="file" accept="image/jpeg,image/png,image/webp" onChange={(e) => form.setData('imagem', e.target.files[0] ?? null)} erro={form.errors.imagem} />
                <button type="submit" className="btn-primario w-full" disabled={form.processing}>
                    Salvar
                </button>
            </form>
        </li>
    );
}

export default function Categorias() {
    const { categorias } = usePage().props;

    return (
        <AdminLayout titulo="Catálogo">
            {Object.entries(GENEROS).map(([genero, nome]) => (
                <section key={genero} className="mb-10">
                    <h2 className="mb-3 text-sm font-semibold uppercase">{nome}</h2>
                    <ul className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        {categorias
                            .filter((c) => c.genero === genero)
                            .map((c) => (
                                <Categoria key={c.id} categoria={c} />
                            ))}
                    </ul>
                </section>
            ))}
        </AdminLayout>
    );
}
