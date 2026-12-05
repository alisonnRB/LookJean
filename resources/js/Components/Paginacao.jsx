import { Link } from '@inertiajs/react';
import { ChevronLeft, ChevronRight } from 'lucide-react';

export default function Paginacao({ pagina }) {
    if (pagina.last_page <= 1) return null;

    const Seta = ({ url, rotulo, children }) =>
        url ? (
            <Link href={url} className="btn-secundario px-3" aria-label={rotulo}>
                {children}
            </Link>
        ) : (
            <span className="btn-secundario px-3 opacity-40" aria-hidden="true">
                {children}
            </span>
        );

    return (
        <nav className="mt-10 flex items-center justify-center gap-4" aria-label="Paginação">
            <Seta url={pagina.prev_page_url} rotulo="Página anterior">
                <ChevronLeft size={18} />
            </Seta>
            <span className="text-sm">
                {pagina.current_page} de {pagina.last_page}
            </span>
            <Seta url={pagina.next_page_url} rotulo="Próxima página">
                <ChevronRight size={18} />
            </Seta>
        </nav>
    );
}
