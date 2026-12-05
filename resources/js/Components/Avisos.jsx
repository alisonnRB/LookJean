import { usePage } from '@inertiajs/react';
import { X } from 'lucide-react';
import { useEffect, useState } from 'react';

export default function Avisos() {
    const { flash } = usePage().props;
    const [aviso, setAviso] = useState(null);

    useEffect(() => {
        const novo = flash.erro ? { texto: flash.erro, erro: true } : flash.sucesso ? { texto: flash.sucesso } : null;
        setAviso(novo);
        if (!novo) return undefined;

        const tempo = setTimeout(() => setAviso(null), 5000);
        return () => clearTimeout(tempo);
    }, [flash]);

    return (
        <div aria-live="polite" className="pointer-events-none fixed inset-x-0 bottom-4 z-50 flex justify-center px-4">
            {aviso && (
                <div className={`pointer-events-auto flex items-center gap-4 px-5 py-3 text-sm text-white shadow-xl ${aviso.erro ? 'bg-wine' : 'bg-ink'}`}>
                    {aviso.texto}
                    <button type="button" onClick={() => setAviso(null)} aria-label="Fechar aviso">
                        <X size={16} />
                    </button>
                </div>
            )}
        </div>
    );
}
