import { Head, Link } from '@inertiajs/react';

const MENSAGENS = {
    403: 'Você não tem acesso a esta página.',
    404: 'Não encontramos o que você procura.',
    429: 'Muitas requisições. Aguarde um instante.',
    500: 'Algo deu errado do nosso lado.',
    503: 'Estamos em manutenção.',
};

export default function Erro({ status }) {
    return (
        <main className="flex min-h-screen flex-col items-center justify-center gap-4 px-4 text-center">
            <Head title={`Erro ${status}`} />
            <h1 className="font-display text-6xl font-semibold">{status}</h1>
            <p>{MENSAGENS[status]}</p>
            <Link href="/" className="btn-primario">
                Voltar à loja
            </Link>
        </main>
    );
}
