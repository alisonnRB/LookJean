import { Link, useForm, usePage } from '@inertiajs/react';
import { ImagePlus, X } from 'lucide-react';
import { useEffect, useMemo, useState } from 'react';
import Campo from '../../Components/Campo';
import AdminLayout from '../../Layouts/AdminLayout';
import { GENEROS } from '../../lib/format';

const MAX_IMAGENS = 5;

export default function RoupaForm({ roupa, tamanhos }) {
    const { categorias } = usePage().props;
    const [linha, setLinha] = useState('');
    const form = useForm({
        nome: roupa?.nome ?? '',
        categoria_id: roupa?.categoria_id ?? '',
        preco: roupa ? (roupa.preco / 100).toFixed(2) : '',
        desconto: roupa?.desconto ?? 0,
        quantidade: roupa?.quantidade ?? 1,
        tamanhos: roupa?.tamanhos ?? [],
        descricao: roupa?.descricao ?? [],
        palavras_chave: roupa?.palavras_chave ?? '',
        manter: roupa?.imagens ?? [],
        novas: [],
    });
    const { data, errors } = form;
    const previas = useMemo(() => data.novas.map((arquivo) => URL.createObjectURL(arquivo)), [data.novas]);

    useEffect(() => () => previas.forEach(URL.revokeObjectURL), [previas]);

    const total = data.manter.length + data.novas.length;
    const erroDe = (prefixo) => Object.entries(errors).find(([k]) => k === prefixo || k.startsWith(`${prefixo}.`))?.[1];
    const campo = (nome, rotulo, extra = {}) => <Campo rotulo={rotulo} value={data[nome]} onChange={(e) => form.setData(nome, e.target.value)} erro={errors[nome]} {...extra} />;

    function adicionarLinha() {
        const texto = linha.trim();
        if (texto && !data.descricao.includes(texto) && data.descricao.length < 8) {
            form.setData('descricao', [...data.descricao, texto]);
            setLinha('');
        }
    }

    function enviar(e) {
        e.preventDefault();
        if (!roupa) {
            form.post('/admin/roupas');
            return;
        }
        // Upload de arquivo precisa ser POST; o método real vai no campo _method.
        form.transform((d) => ({ ...d, _method: 'put' }));
        form.post(`/admin/roupas/${roupa.id}`);
    }

    return (
        <AdminLayout titulo={roupa ? 'Editar peça' : 'Nova peça'}>
            <form onSubmit={enviar} className="grid max-w-5xl gap-6 lg:grid-cols-2">
                <fieldset className="cartao h-fit">
                    <legend className="sr-only">Imagens</legend>
                    <h2 className="mb-3 text-sm font-semibold uppercase">
                        Imagens ({total}/{MAX_IMAGENS})
                    </h2>
                    <ul className="grid grid-cols-3 gap-2">
                        {data.manter.map((caminho) => (
                            <Miniatura key={caminho} src={`/storage/${caminho}`} aoRemover={() => form.setData('manter', data.manter.filter((c) => c !== caminho))} />
                        ))}
                        {previas.map((url, i) => (
                            <Miniatura key={url} src={url} aoRemover={() => form.setData('novas', data.novas.filter((_, j) => j !== i))} />
                        ))}
                        {total < MAX_IMAGENS && (
                            <li>
                                <label className="flex aspect-[3/4] cursor-pointer flex-col items-center justify-center gap-2 border border-dashed border-ink/30 text-xs has-focus-visible:outline-2 has-focus-visible:outline-wine">
                                    <ImagePlus size={24} /> Enviar foto
                                    <input
                                        type="file"
                                        className="sr-only"
                                        accept="image/jpeg,image/png,image/webp"
                                        multiple
                                        onChange={(e) => {
                                            form.setData('novas', [...data.novas, ...e.target.files].slice(0, MAX_IMAGENS - data.manter.length));
                                            e.target.value = '';
                                        }}
                                    />
                                </label>
                            </li>
                        )}
                    </ul>
                    <p className="mt-2 text-xs text-ink/55">JPG, PNG ou WebP, até 4 MB cada.</p>
                    {erroDe('novas') && <p className="mt-1 text-xs text-wine">{erroDe('novas')}</p>}
                </fieldset>

                <div className="cartao space-y-4">
                    {campo('nome', 'Nome da peça', { required: true, maxLength: 120 })}
                    {campo('categoria_id', 'Categoria', {
                        como: 'select',
                        required: true,
                        children: [
                            <option key="" value="">
                                Escolha…
                            </option>,
                            ...categorias.map((c) => (
                                <option key={c.id} value={c.id}>
                                    {c.nome} ({GENEROS[c.genero]})
                                </option>
                            )),
                        ],
                    })}
                    <div className="grid grid-cols-3 gap-3">
                        {campo('preco', 'Preço (R$)', { type: 'number', step: '0.01', min: 1, required: true })}
                        {campo('desconto', 'Desconto (%)', { type: 'number', min: 0, max: 90, required: true })}
                        {campo('quantidade', 'Estoque', { type: 'number', min: 0, required: true })}
                    </div>
                    <fieldset>
                        <legend className="mb-1 text-xs font-medium text-ink/70">Tamanhos</legend>
                        <div className="flex flex-wrap gap-4">
                            {tamanhos.map((t) => (
                                <label key={t} className="flex items-center gap-2 text-sm">
                                    <input
                                        type="checkbox"
                                        className="size-4 accent-ink"
                                        checked={data.tamanhos.includes(t)}
                                        onChange={(e) => form.setData('tamanhos', e.target.checked ? [...data.tamanhos, t] : data.tamanhos.filter((x) => x !== t))}
                                    />
                                    {t}
                                </label>
                            ))}
                        </div>
                        {erroDe('tamanhos') && <p className="mt-1 text-xs text-wine">{erroDe('tamanhos')}</p>}
                    </fieldset>
                    <div>
                        <div className="flex items-end gap-2">
                            <Campo
                                className="flex-1"
                                rotulo="Descrição (uma característica por vez)"
                                value={linha}
                                maxLength={120}
                                onChange={(e) => setLinha(e.target.value)}
                                onKeyDown={(e) => {
                                    if (e.key === 'Enter') {
                                        e.preventDefault();
                                        adicionarLinha();
                                    }
                                }}
                            />
                            <button type="button" className="btn-secundario px-4" onClick={adicionarLinha}>
                                Adicionar
                            </button>
                        </div>
                        <ul className="mt-2 flex flex-wrap gap-2">
                            {data.descricao.map((texto) => (
                                <li key={texto} className="flex items-center gap-2 bg-ink px-2 py-1 text-xs text-white">
                                    {texto}
                                    <button type="button" aria-label={`Remover ${texto}`} onClick={() => form.setData('descricao', data.descricao.filter((x) => x !== texto))}>
                                        <X size={12} />
                                    </button>
                                </li>
                            ))}
                        </ul>
                        {erroDe('descricao') && <p className="mt-1 text-xs text-wine">{erroDe('descricao')}</p>}
                    </div>
                    {campo('palavras_chave', 'Palavras-chave para a busca', { maxLength: 255 })}
                    <div className="flex gap-3">
                        <Link href="/admin/roupas" className="btn-secundario flex-1">
                            Cancelar
                        </Link>
                        <button type="submit" className="btn-primario flex-1" disabled={form.processing}>
                            Salvar
                        </button>
                    </div>
                </div>
            </form>
        </AdminLayout>
    );
}

function Miniatura({ src, aoRemover }) {
    return (
        <li className="relative aspect-[3/4] bg-sand">
            <img src={src} alt="" className="h-full w-full object-contain" />
            <button type="button" onClick={aoRemover} className="absolute top-1 right-1 bg-white p-1 shadow" aria-label="Remover imagem">
                <X size={14} />
            </button>
        </li>
    );
}
