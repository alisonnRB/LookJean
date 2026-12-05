import { Head, Link, router, usePage } from '@inertiajs/react';
import { LogOut, Plus } from 'lucide-react';
import Avisos from '../Components/Avisos';

const MENU = [
    ['Estoque', '/admin/roupas'],
    ['Pedidos', '/admin/pedidos'],
    ['Catálogo', '/admin/categorias'],
    ['Destaques', '/admin/destaques'],
    ['Mídias', '/admin/midias'],
    ['Vendas', '/admin/vendas'],
];

export default function AdminLayout({ titulo, children }) {
    const { url, props } = usePage();

    return (
        <div className="min-h-screen lg:grid lg:grid-cols-[15rem_1fr]">
            <Head title={`${titulo} · Admin`} />
            <aside className="border-b border-ink/10 bg-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:border-r lg:border-b-0 lg:p-5">
                <div className="flex items-center justify-between gap-3 p-4 lg:block lg:p-0">
                    <Link href="/" className="font-display text-xl font-semibold">
                        LookJeans
                    </Link>
                    <Link href="/admin/roupas/create" className="btn-primario lg:mt-5 lg:w-full">
                        <Plus size={16} /> Novo
                    </Link>
                </div>
                <nav aria-label="Administração" className="flex overflow-x-auto px-2 pb-2 lg:mt-6 lg:block lg:space-y-1 lg:p-0">
                    {MENU.map(([nome, href]) => {
                        const ativo = url.startsWith(href);
                        return (
                            <Link
                                key={href}
                                href={href}
                                aria-current={ativo ? 'page' : undefined}
                                className={`block shrink-0 border-b-2 px-3 py-2 text-sm lg:border-b-0 lg:border-l-2 ${ativo ? 'border-ink font-semibold' : 'border-transparent text-ink/50 hover:text-ink'}`}
                            >
                                {nome}
                            </Link>
                        );
                    })}
                </nav>
                <button type="button" onClick={() => router.post('/admin/logout')} className="flex items-center gap-2 px-5 py-3 text-sm text-ink/60 hover:text-wine lg:mt-auto lg:px-3">
                    <LogOut size={16} /> Sair ({props.adm?.usuario})
                </button>
            </aside>
            <main className="min-w-0 p-4 sm:p-8">
                <h1 className="titulo mb-6">{titulo}</h1>
                {children}
            </main>
            <Avisos />
        </div>
    );
}
