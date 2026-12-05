#!/bin/sh
# Cria o .env com segredos aleatórios. Não sobrescreve um .env existente.
set -eu
cd "$(dirname "$0")/.."

if [ -e .env ]; then
    echo ".env já existe; nada foi alterado."
    exit 0
fi

aleatorio() { openssl rand -hex "$1"; }

umask 077
sed \
    -e "s|^APP_KEY=.*|APP_KEY=base64:$(openssl rand -base64 32)|" \
    -e "s|^DB_PASSWORD=.*|DB_PASSWORD=$(aleatorio 24)|" \
    -e "s|^DB_ROOT_PASSWORD=.*|DB_ROOT_PASSWORD=$(aleatorio 24)|" \
    -e "s|^ADMIN_PASSWORD=.*|ADMIN_PASSWORD=$(aleatorio 12)|" \
    .env.example > .env

echo ".env criado. Usuário e senha do painel estão em ADMIN_USER e ADMIN_PASSWORD."
