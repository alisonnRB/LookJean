import { router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import Campo from '../../Components/Campo';
import AdminLayout from '../../Layouts/AdminLayout';

function Posicao({ posicao, destaque }) {
    const form = useForm({ titulo: destaque?.titulo ?? '', link: destaque?.link ?? '/produtos', imagem: null });
    const [versao, setVersao] = useState(0);

    function enviar(e) {
        e.preventDefault();
        form.post(`/admin/destaques/${posicao}`, {
            preserveScroll: true,
            onSuccess: () => {
                form.setData('imagem', null);
                setVersao((v) => v + 1);
            },
        });
    }

    function remover() {
        router.delete(`/admin/destaques/${posicao}`, {
            preserveScroll: true,
            onSuccess: () => form.setData({ titulo: '', link: '/produtos', imagem: null }),
        });
    }

    return (
        <li>
            <form onSubmit={enviar} className="cartao space-y-3">
                <h2 className="text-sm font-semibold uppercase">Posição {posicao}</h2>
                <div className="flex aspect-[1920/813] items-center justify-center bg-sand text-xs text-ink/50">
                    {destaque ? <img src={destaque.imagem_url} alt={destaque.titulo} className="h-full w-full object-cover" /> : 'Vazio'}
                </div>
                <Campo key={versao} rotulo="Imagem (ideal 1920×813)" type="file" accept="image/jpeg,image/png,image/webp" onChange={(e) => form.setData('imagem', e.target.files[0] ?? null)} erro={form.errors.imagem} />
                <Campo rotulo="Texto alternativo" value={form.data.titulo} onChange={(e) => form.setData('titulo', e.target.value)} erro={form.errors.titulo} maxLength={120} required />
                <Campo rotulo="Link interno (ex.: /produtos?promocao=1)" value={form.data.link} onChange={(e) => form.setData('link', e.target.value)} erro={form.errors.link} maxLength={200} required />
                <div className="flex gap-3">
                    {destaque && (
                        <button type="button" className="btn-secundario" onClick={remover}>
                            Remover
                        </button>
                    )}
                    <button type="submit" className="btn-primario flex-1" disabled={form.processing}>
                        Salvar
                    </button>
                </div>
            </form>
        </li>
    );
}

export default function Destaques({ destaques, posicoes }) {
    return (
        <AdminLayout titulo="Destaques">
            <ul className="grid max-w-5xl gap-4 md:grid-cols-2">
                {Array.from({ length: posicoes }, (_, i) => i + 1).map((posicao) => (
                    <Posicao key={posicao} posicao={posicao} destaque={destaques.find((d) => d.posicao === posicao)} />
                ))}
            </ul>
        </AdminLayout>
    );
}
