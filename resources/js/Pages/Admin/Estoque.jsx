import { Link, router } from '@inertiajs/react';
import { Pencil, Search, Trash2 } from 'lucide-react';
import { useState } from 'react';
import Modal from '../../Components/Modal';
import Paginacao from '../../Components/Paginacao';
import Preco from '../../Components/Preco';
import AdminLayout from '../../Layouts/AdminLayout';
import { GENEROS } from '../../lib/format';

export default function Estoque({ roupas, busca }) {
    const [termo, setTermo] = useState(busca);
    const [excluir, setExcluir] = useState(null);

    function buscar(e) {
        e.preventDefault();
        router.get('/admin/roupas', termo ? { busca: termo } : {}, { preserveState: true });
    }

    return (
        <AdminLayout titulo="Estoque">
            <form onSubmit={buscar} role="search" className="mb-5 flex max-w-lg">
                <input type="search" className="campo" value={termo} onChange={(e) => setTermo(e.target.value)} placeholder="Buscar por nome" aria-label="Buscar por nome" maxLength={60} />
                <button type="submit" className="btn-primario px-4" aria-label="Buscar">
                    <Search size={16} />
                </button>
            </form>

            {roupas.data.length === 0 && <p>Nenhuma peça encontrada.</p>}

            <ul className="space-y-2">
                {roupas.data.map((roupa) => (
                    <li key={roupa.id} className="flex flex-wrap items-center gap-4 border border-ink/10 bg-white p-3">
                        <img src={roupa.imagens_urls[0]} alt="" className="h-20 w-16 bg-sand object-contain object-bottom" />
                        <div className="min-w-40 flex-1">
                            <p className="text-sm font-semibold">{roupa.nome}</p>
                            <p className="text-xs text-ink/55">
                                {roupa.categoria.nome} · {GENEROS[roupa.categoria.genero]} · {roupa.tamanhos.join(', ')}
                            </p>
                            <Preco roupa={roupa} />
                        </div>
                        <p className={`text-sm ${roupa.quantidade === 0 ? 'font-semibold text-wine' : ''}`}>{roupa.quantidade} em estoque</p>
                        <div className="flex gap-2">
                            <Link href={`/admin/roupas/${roupa.id}/edit`} className="btn-secundario px-3" aria-label={`Editar ${roupa.nome}`}>
                                <Pencil size={16} />
                            </Link>
                            <button type="button" className="btn-secundario px-3 hover:text-wine" onClick={() => setExcluir(roupa)} aria-label={`Excluir ${roupa.nome}`}>
                                <Trash2 size={16} />
                            </button>
                        </div>
                    </li>
                ))}
            </ul>
            <Paginacao pagina={roupas} />

            <Modal aberto={Boolean(excluir)} aoFechar={() => setExcluir(null)} titulo="Excluir peça?">
                <p className="mb-4 text-sm">{excluir?.nome} sairá da loja. Pedidos antigos continuam no histórico.</p>
                <div className="flex gap-3">
                    <button type="button" className="btn-secundario flex-1" onClick={() => setExcluir(null)}>
                        Cancelar
                    </button>
                    <button
                        type="button"
                        className="btn-primario flex-1"
                        onClick={() => router.delete(`/admin/roupas/${excluir.id}`, { preserveScroll: true, onFinish: () => setExcluir(null) })}
                    >
                        Excluir
                    </button>
                </div>
            </Modal>
        </AdminLayout>
    );
}
