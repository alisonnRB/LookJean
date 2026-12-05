import { Head, Link, useForm } from '@inertiajs/react';
import Avisos from '../../Components/Avisos';
import Campo from '../../Components/Campo';

export default function Login() {
    const form = useForm({ usuario: '', password: '' });

    function enviar(e) {
        e.preventDefault();
        form.post('/admin/login', { onError: () => form.reset('password') });
    }

    return (
        <main className="flex min-h-screen flex-col items-center justify-center gap-4 px-4">
            <Head title="Login" />
            <form onSubmit={enviar} className="cartao w-full max-w-sm space-y-4">
                <h1 className="text-center font-display text-2xl font-semibold">LookJeans · Admin</h1>
                <Campo rotulo="Usuário" value={form.data.usuario} onChange={(e) => form.setData('usuario', e.target.value)} erro={form.errors.usuario} autoComplete="username" required />
                <Campo rotulo="Senha" type="password" value={form.data.password} onChange={(e) => form.setData('password', e.target.value)} erro={form.errors.password} autoComplete="current-password" required />
                <button type="submit" className="btn-primario w-full" disabled={form.processing}>
                    Entrar
                </button>
            </form>
            <Link href="/" className="text-sm underline">
                Voltar à loja
            </Link>
            <Avisos />
        </main>
    );
}
