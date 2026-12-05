import { Head, Link, router, usePage } from '@inertiajs/react';
import { AtSign, Info, Mail, Menu, MessageCircle, Phone, Search, ShoppingBag, Users, X } from 'lucide-react';
import { useState } from 'react';
import logo from '../../images/logo.jpg';
import Avisos from '../Components/Avisos';
import { GENEROS } from '../lib/format';

function Logo({ className = '' }) {
    return <img src={logo} alt="LookJeans, moda atemporal" className={`object-cover ${className}`} />;
}

function Busca({ className = '', aoBuscar }) {
    const [termo, setTermo] = useState('');

    function enviar(e) {
        e.preventDefault();
        aoBuscar?.();
        router.get('/produtos', termo.trim() ? { busca: termo.trim() } : {});
    }

    return (
        <form role="search" onSubmit={enviar} className={`flex bg-white/10 focus-within:bg-white ${className} group`}>
            <input
                type="search"
                value={termo}
                onChange={(e) => setTermo(e.target.value)}
                maxLength={60}
                placeholder="O que você procura?"
                aria-label="Buscar produtos"
                className="min-h-10 w-full min-w-0 bg-transparent px-3 text-base text-white outline-none group-focus-within:text-ink placeholder:text-white/60 group-focus-within:placeholder:text-ink/40 sm:text-sm"
            />
            <button type="submit" aria-label="Buscar" className="px-3 text-white group-focus-within:text-ink">
                <Search size={18} />
            </button>
        </form>
    );
}

function Cabecalho() {
    const { carrinhoTotal } = usePage().props;
    const [menu, setMenu] = useState(false);
    const links = [
        ['Feminino', '/produtos?genero=feminino'],
        ['Masculino', '/produtos?genero=masculino'],
        ['Promoções', '/produtos?promocao=1'],
        ['Meus pedidos', '/acompanhar'],
    ];

    return (
        <header className="sticky top-0 z-40 bg-black text-white">
            <div className="container-loja flex h-16 items-center gap-3 lg:h-20 lg:gap-8">
                <button type="button" className="-ml-2 p-2 lg:hidden" onClick={() => setMenu(!menu)} aria-expanded={menu} aria-label="Menu">
                    {menu ? <X size={22} /> : <Menu size={22} />}
                </button>
                <Link href="/" className="shrink-0">
                    <Logo className="h-14 w-20 lg:h-[72px] lg:w-24" />
                </Link>
                <nav className="hidden gap-6 text-sm lg:flex" aria-label="Principal">
                    {links.map(([nome, url]) => (
                        <Link key={url} href={url} className="whitespace-nowrap text-white/80 hover:text-white">
                            {nome}
                        </Link>
                    ))}
                </nav>
                <Busca className="ml-auto hidden max-w-sm flex-1 md:flex" />
                <a href="#contato" className="ml-auto p-2 md:ml-0" aria-label="Atendimento">
                    <MessageCircle size={22} />
                </a>
                <Link href="/carrinho" className="relative -mr-2 p-2" aria-label={`Carrinho com ${carrinhoTotal} itens`}>
                    <ShoppingBag size={22} />
                    {carrinhoTotal > 0 && (
                        <span className="absolute top-0 right-0 flex h-5 min-w-5 items-center justify-center rounded-full bg-wine px-1 text-[11px] font-semibold">
                            {carrinhoTotal}
                        </span>
                    )}
                </Link>
            </div>
            <div className="container-loja pb-3 md:hidden">
                <Busca />
            </div>
            {menu && (
                <nav className="border-t border-white/10 lg:hidden" aria-label="Menu móvel">
                    {links.map(([nome, url]) => (
                        <Link key={url} href={url} onClick={() => setMenu(false)} className="container-loja block py-3 text-sm">
                            {nome}
                        </Link>
                    ))}
                </nav>
            )}
        </header>
    );
}

function Rodape() {
    const { midias } = usePage().props;
    const item = 'flex items-center gap-3 text-sm text-white/70';

    return (
        <footer id="contato" className="mt-20 bg-black text-white">
            <div className="container-loja grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <h2 className="mb-4 text-sm font-semibold uppercase">Entre em contato</h2>
                    <ul className="space-y-3">
                        {midias?.telefone && (
                            <li className={item}>
                                <Phone size={16} /> {midias.telefone}
                            </li>
                        )}
                        {midias?.whatsapp && (
                            <li className={item}>
                                <MessageCircle size={16} /> {midias.whatsapp}
                            </li>
                        )}
                        {midias?.email && (
                            <li className={item}>
                                <Mail size={16} />
                                <a href={`mailto:${midias.email}`} className="break-all hover:text-white">
                                    {midias.email}
                                </a>
                            </li>
                        )}
                    </ul>
                </div>
                <div>
                    <h2 className="mb-4 text-sm font-semibold uppercase">Departamentos</h2>
                    <ul className="space-y-2 text-sm text-white/70">
                        {Object.entries(GENEROS).map(([genero, nome]) => (
                            <li key={genero}>
                                <Link href={`/produtos?genero=${genero}`} className="hover:text-white">
                                    {nome}
                                </Link>
                            </li>
                        ))}
                        <li>
                            <Link href="/produtos?promocao=1" className="hover:text-white">
                                Promoções
                            </Link>
                        </li>
                        <li>
                            <Link href="/informacoes" className="hover:text-white">
                                Sobre, trocas e privacidade
                            </Link>
                        </li>
                        <li>
                            <Link href="/acompanhar" className="hover:text-white">
                                Acompanhar pedido
                            </Link>
                        </li>
                    </ul>
                </div>
                <div>
                    <h2 className="mb-4 text-sm font-semibold uppercase">Permaneça conectado</h2>
                    <ul className="space-y-3">
                        {[
                            ['Instagram', midias?.instagram, AtSign],
                            ['Facebook', midias?.facebook, Users],
                        ].map(
                            ([nome, url, Icone]) =>
                                url && (
                                    <li key={nome} className={item}>
                                        <Icone size={16} />
                                        <a href={url} target="_blank" rel="noopener noreferrer" className="hover:text-white">
                                            {nome}
                                        </a>
                                    </li>
                                ),
                        )}
                    </ul>
                </div>
                <Logo className="h-36 w-40 lg:justify-self-end" />
            </div>
            <p className="border-t border-white/10 py-4 text-center text-xs text-white/50">Loja de demonstração. Nenhuma venda é real.</p>
        </footer>
    );
}

export default function LojaLayout({ titulo, children }) {
    return (
        <div className="flex min-h-screen flex-col">
            <Head title={titulo} />
            <a href="#conteudo" className="sr-only focus:not-sr-only focus:bg-white focus:p-2">
                Pular para o conteúdo
            </a>
            <p className="flex items-center justify-center gap-2 bg-rose px-4 py-1.5 text-center text-xs font-medium">
                <Info size={14} className="shrink-0" /> Demonstração: nada é cobrado nem enviado. Não use dados reais.
            </p>
            <Cabecalho />
            <main id="conteudo" className="flex-1">
                {children}
            </main>
            <Rodape />
            <Avisos />
        </div>
    );
}
