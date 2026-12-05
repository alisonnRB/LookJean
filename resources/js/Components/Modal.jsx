import { X } from 'lucide-react';
import { useEffect, useRef } from 'react';

/** Usa <dialog>, que já cuida de foco, Esc e fundo inerte. */
export default function Modal({ aberto, aoFechar, titulo, children }) {
    const ref = useRef(null);

    useEffect(() => {
        const dialogo = ref.current;
        if (aberto && !dialogo.open) dialogo.showModal();
        if (!aberto && dialogo.open) dialogo.close();
    }, [aberto]);

    return (
        <dialog ref={ref} onClose={aoFechar} aria-label={titulo} className="m-auto w-[min(92vw,26rem)] bg-white p-0 text-ink backdrop:bg-black/60">
            <div className="relative p-6 text-center">
                <button type="button" onClick={aoFechar} className="absolute top-3 right-3 p-1" aria-label="Fechar">
                    <X size={18} />
                </button>
                <h2 className="mb-4 px-6 font-display text-2xl font-semibold">{titulo}</h2>
                {children}
            </div>
        </dialog>
    );
}
