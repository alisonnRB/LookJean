# LookJeans

Vitrine de moda plus size (GG ao XLG) com painel administrativo.

> **É uma demonstração.** Não há gateway de pagamento: o checkout é simulado,
> nenhum dado de cartão ou CPF é pedido e nada é cobrado ou enviado.

Laravel 13 · PHP 8.5 · Inertia 3 · React 19 · Tailwind 4 · Vite 8 · MariaDB 12.3

## Como rodar

Precisa de Docker (com Compose) e `openssl`.

```sh
./docker/setup.sh              # cria o .env com segredos aleatórios (uma vez)
docker compose up -d --build
```

- Loja: <http://localhost:8080>
- Painel: <http://localhost:8080/admin/login> (usuário e senha em `ADMIN_USER` / `ADMIN_PASSWORD` no `.env`)

Na primeira inicialização o banco é migrado e preenchido com 25 peças de teste.

`ADMIN_PASSWORD` só é usada para criar o primeiro administrador; alterá-la depois não muda a senha.

Para começar do zero (apaga banco e uploads):

```sh
docker compose down -v && docker compose up -d --build
```

Outra porta: defina `APP_PORT` e `APP_URL` no `.env`.

## Testes

```sh
docker build --target test -t lookjean-test . && docker run --rm lookjean-test
```

## Antes de publicar na internet

- Coloque um proxy com HTTPS na frente, ligue `SESSION_SECURE_COOKIE=true` e adicione HSTS.
- Configure os proxies confiáveis em `bootstrap/app.php`; sem isso o limite de requisições enxerga só o IP do proxy.
- Confirme o direito de uso das fotos em `database/seeders/imagens/` (vieram do protótipo no Figma).
- Apague pedidos periodicamente: visitantes podem digitar dados reais mesmo com o aviso.
