<div align="center">

# 👖 LookJeans

**E-commerce de moda plus size (GG ao XLG) com loja completa e painel administrativo de estoque, pedidos, vitrine e vendas.**

![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.5-777BB4?style=flat-square&logo=php&logoColor=white)
![Inertia](https://img.shields.io/badge/Inertia_3-9553E9?style=flat-square&logo=inertia&logoColor=white)
![React](https://img.shields.io/badge/React_19-20232A?style=flat-square&logo=react&logoColor=61DAFB)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB_12-003545?style=flat-square&logo=mariadb&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=flat-square&logo=docker&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-3C9CD7?style=flat-square&logo=php&logoColor=white)

</div>

> ⚠️ **Projeto de demonstração.** Não há gateway de pagamento: o checkout é simulado, nenhum dado de cartão ou CPF é pedido e nada é cobrado ou enviado.

---

## 🎯 Propósito

Quem veste tamanhos grandes costuma ter pouca opção nas lojas e, nas que existem, a grade plus size aparece escondida no meio do catálogo. A **LookJeans** é uma loja pensada desde o início para esse público, com peças do GG ao XLG.

Do outro lado, a dona da loja precisa cuidar de tudo sem depender de um programador: cadastrar peças, controlar o estoque, mudar a vitrine e saber o que está vendendo. Por isso o projeto tem duas partes: a **loja**, para o cliente, e um **painel administrativo**, para quem administra o negócio.

## ✨ Funcionalidades

### 🛍️ Loja

- Vitrine com destaques escolhidos pela administração.
- Catálogo paginado e página de cada peça com URL amigável (slug).
- Carrinho com adição, alteração de quantidade e remoção.
- Checkout que gera um pedido com código próprio.
- **Acompanhamento do pedido** pelo código, sem precisar de conta.
- Página de informações da loja.

### 🧑‍💼 Painel administrativo

- **Peças (estoque):** cadastro, edição e exclusão, com upload de imagens.
- **Pedidos:** listagem e atualização de status.
- **Categorias** e **destaques** da vitrine por posição.
- **Mídias:** imagens institucionais da loja.
- **Vendas:** pedidos, valor arrecadado, itens vendidos, estoque total e ranking de categorias mais vendidas.

## 💡 Destaques técnicos

- **Sem venda de estoque duplicada**: o checkout roda dentro de uma **transação** e trava as peças com `lockForUpdate()`, então dois clientes não compram a última unidade ao mesmo tempo.
- **Monólito moderno com Inertia.js**: rotas e controllers em Laravel, telas em React, sem precisar de uma API separada.
- **Validação com Form Requests** (`CheckoutRequest`, `RoupaRequest`) e **rate limiting** por área (loja, pedidos e login).
- **Uploads seguros**: só JPG, PNG e WebP (SVG bloqueado por poder carregar script), limite de tamanho e dimensões, nome aleatório e extensão definida pelo conteúdo, nunca pelo nome enviado.
- **Cabeçalhos de segurança no nginx**: CSP restritiva, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy` e `Cross-Origin-Opener-Policy`.
- **Sessões administrativas protegidas** com `auth.session` e segredos gerados aleatoriamente por script na instalação.
- **Relatório de vendas** com agregações SQL (joins e `GROUP BY`) pelo Query Builder.
- **Testes automatizados** (PHPUnit) da loja e do painel, rodando num estágio próprio do Dockerfile.
- **Ambiente completo com Docker Compose**: na primeira subida o banco é migrado e populado com 25 peças de teste.

## 🛠️ Stack

| Camada | Tecnologias |
|---|---|
| Back-end | Laravel 13, PHP 8.5 |
| Front-end | Inertia 3, React 19, Tailwind CSS 4, Vite 8, lucide-react |
| Banco de dados | MariaDB 12.3 |
| Testes | PHPUnit 12, Faker, Mockery, Laravel Pint |
| Infra | Docker, Docker Compose, nginx |

## 🚀 Como executar

Precisa de Docker (com Compose) e `openssl`.

```sh
./docker/setup.sh              # cria o .env com segredos aleatórios (uma vez)
docker compose up -d --build
```

- **Loja:** <http://localhost:8080>
- **Painel:** <http://localhost:8080/admin/login> (usuário e senha em `ADMIN_USER` / `ADMIN_PASSWORD` no `.env`)

Na primeira inicialização o banco é migrado e preenchido com 25 peças de teste. `ADMIN_PASSWORD` só é usada para criar o primeiro administrador; alterá-la depois não muda a senha.

Para começar do zero (apaga banco e uploads):

```sh
docker compose down -v && docker compose up -d --build
```

Para usar outra porta, defina `APP_PORT` e `APP_URL` no `.env`.

### Testes

```sh
docker build --target test -t lookjean-test . && docker run --rm lookjean-test
```

## 📁 Estrutura

```
app/
├── Http/Controllers/Loja/    # Vitrine, carrinho, checkout e pedidos
├── Http/Controllers/Admin/   # Peças, pedidos, categorias, destaques, mídias, vendas e sessão
├── Http/Requests/            # Validação dos formulários
├── Models/                   # Roupa, Categoria, Pedido, PedidoItem, Destaque, Midia, Adm
└── Support/                  # Carrinho e tratamento de imagens
database/                     # Migrations e seeders (catálogo de exemplo)
resources/js/Pages/           # Telas React da loja e do painel
docker/                       # nginx, PHP, cabeçalhos de segurança e scripts
tests/                        # Testes da loja e do painel
```

## 🌐 Antes de publicar na internet

- Coloque um proxy com HTTPS na frente, ligue `SESSION_SECURE_COOKIE=true` e adicione HSTS.
- Configure os proxies confiáveis em `bootstrap/app.php`; sem isso o limite de requisições enxerga só o IP do proxy.
- Confirme o direito de uso das fotos em `database/seeders/imagens/` (vieram do protótipo no Figma).
- Apague pedidos periodicamente: visitantes podem digitar dados reais mesmo com o aviso.

## 👤 Autor

Desenvolvido por **Álison De Rozado Batista**.

[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=flat-square&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/alisonrbatista/)
[![Portfólio](https://img.shields.io/badge/Portf%C3%B3lio-111111?style=flat-square&logo=vercel&logoColor=white)](https://new-portifolio-iota.vercel.app)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/alisonnRB)
