import LojaLayout from '../../Layouts/LojaLayout';

const SECOES = [
    ['Sobre', 'A LookJeans é uma vitrine de demonstração de moda plus size, do GG ao XLG, nas linhas feminina e masculina. Não é uma loja em funcionamento.'],
    ['Trocas e devoluções', 'Como nada é vendido nem entregue, não há trocas ou devoluções. Em uma loja real, esta seção explicaria prazos e condições.'],
    ['Privacidade', 'Use apenas dados fictícios. O que for digitado no checkout fica no banco de dados desta instalação e pode ser visto por quem a administra. Cookies são usados somente para manter o carrinho, a sessão e a proteção dos formulários.'],
];

export default function Informacoes() {
    return (
        <LojaLayout titulo="Sobre">
            <div className="container-loja max-w-3xl space-y-10 py-12">
                {SECOES.map(([titulo, texto]) => (
                    <section key={titulo}>
                        <h2 className="titulo mb-3">{titulo}</h2>
                        <p className="leading-relaxed text-ink/75">{texto}</p>
                    </section>
                ))}
            </div>
        </LojaLayout>
    );
}
