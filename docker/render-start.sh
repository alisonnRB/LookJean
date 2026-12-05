#!/bin/sh
# Inicialização em container único (ex.: Render): nginx + php-fpm juntos.
set -e
cd /var/www/html

# O Render gera APP_KEY como 32 bytes em base64, sem o prefixo que o Laravel espera.
case "$APP_KEY" in
    base64:*) ;;
    ?*) export APP_KEY="base64:$APP_KEY" ;;
esac

# O Render informa a porta pela variável PORT (padrão 10000).
sed -i "s/__PORT__/${PORT:-10000}/" /etc/nginx/http.d/default.conf

# O disco desta hospedagem é apagado a cada reinício, mas o banco não: as imagens do
# catálogo de demonstração são copiadas de novo para não ficarem quebradas.
for pasta in destaques categorias roupas; do
    mkdir -p "storage/app/public/$pasta"
    cp -n database/seeders/imagens/* "storage/app/public/$pasta/"
done
ln -sfn /var/www/html/storage/app/public public/storage

# Migrations, dados iniciais e caches (o mesmo script usado no docker compose).
entrypoint true

chown -R www-data:www-data storage bootstrap/cache

php-fpm --daemonize
exec nginx -g 'daemon off;'
