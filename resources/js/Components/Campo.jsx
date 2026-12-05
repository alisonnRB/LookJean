import { useId } from 'react';

export default function Campo({ rotulo, erro, como: Elemento = 'input', className = '', children, ...props }) {
    const id = useId();

    return (
        <div className={className}>
            <label htmlFor={id} className="mb-1 block text-xs font-medium text-ink/70">
                {rotulo}
            </label>
            <Elemento id={id} className="campo" aria-invalid={erro ? true : undefined} aria-describedby={erro ? `${id}-erro` : undefined} {...props}>
                {children}
            </Elemento>
            {erro && (
                <p id={`${id}-erro`} className="mt-1 text-xs text-wine">
                    {erro}
                </p>
            )}
        </div>
    );
}
