const moeda = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });

/** Recebe centavos. */
export const reais = (centavos) => moeda.format(centavos / 100);

export const data = (iso) => new Date(iso).toLocaleDateString('pt-BR');

export const GENEROS = { feminino: 'Feminino', masculino: 'Masculino' };

export const STATUS = { pago: 'Pago (simulado)', enviado: 'A caminho', entregue: 'Entregue', cancelado: 'Cancelado' };

export const PAGAMENTOS = { pix: 'Pix', boleto: 'Boleto', cartao: 'Cartão de crédito' };
