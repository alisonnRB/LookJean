# syntax=docker/dockerfile:1

# ---- PHP base ----
FROM php:8.5-fpm-alpine AS base
RUN docker-php-ext-install pdo_mysql \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php.ini "$PHP_INI_DIR/conf.d/zz-app.ini"
WORKDIR /var/www/html

# ---- Dependências PHP ----
FROM base AS composer
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./

FROM composer AS vendor
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress

# ---- Assets (React/Vite) ----
FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# ---- Testes ----
FROM composer AS test
RUN composer install --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress
COPY . .
RUN composer dump-autoload --optimize && touch .env
CMD ["php", "artisan", "test"]

# ---- Código pronto para produção ----
FROM composer AS build
COPY --from=vendor /var/www/html/vendor ./vendor
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN composer dump-autoload --no-dev --classmap-authoritative

# ---- Aplicação ----
FROM base AS app
# O código pertence ao root: o processo só escreve em storage e no cache.
COPY --from=build /var/www/html /var/www/html
RUN chown -R www-data:www-data storage bootstrap/cache
COPY --chmod=755 docker/entrypoint.sh /usr/local/bin/entrypoint
USER www-data
ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]

# ---- Servidor web ----
FROM nginxinc/nginx-unprivileged:stable-alpine AS web
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf
COPY docker/security-headers.conf /etc/nginx/security-headers.conf
COPY --from=build /var/www/html/public /var/www/html/public

# ---- Container único (ex.: Render) ----
# nginx + php-fpm na mesma imagem, escutando na porta da variável PORT.
# O compose continua usando os estágios "app" e "web".
FROM app AS render
USER root
RUN apk add --no-cache nginx && mkdir -p /run/nginx
COPY docker/security-headers.conf /etc/nginx/security-headers.conf
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
# server_tokens já vem no nginx.conf principal do Alpine (repetido, o nginx não sobe)
RUN sed -i -e 's/listen 8080;/listen __PORT__;/' -e 's/fastcgi_pass app:9000;/fastcgi_pass 127.0.0.1:9000;/' \
        -e '/^server_tokens/d' /etc/nginx/http.d/default.conf
COPY --chmod=755 docker/render-start.sh /usr/local/bin/render-start
ENTRYPOINT ["render-start"]
CMD []
