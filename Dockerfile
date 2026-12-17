# ==============================================================================
# Multi-stage Dockerfile otimizado para Google Cloud Run (LOG TRF - Coca-Cola)
# Mesma estrutura raiz=public + logtrf-app/ usada no deploy Git da Hostinger!
# ==============================================================================

# Estagio 1: Build otimizado de producao do Front-end (Vite 8 + Tailwind v4 + React 19)
FROM node:22-alpine AS frontend-builder
WORKDIR /app

COPY package.json package-lock.json vite.config.js ./
RUN npm ci --no-audit --no-fund

COPY logtrf-app/resources ./logtrf-app/resources
COPY images ./images
COPY icons ./icons

RUN npm run build

# Estagio 2: Dependencias PHP de producao (Composer sem dev + autoloader otimizado)
FROM composer:2.8 AS composer-builder
WORKDIR /app/logtrf-app

COPY logtrf-app/composer.json logtrf-app/composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

# Estagio 3: Runtime final ultraleve (PHP 8.3 + Apache + OPcache JIT)
FROM php:8.3-apache AS runtime

# Instala extensoes PHP de producao (MySQL/Cloud SQL, SQLite, Intl, Zip, BCMath, OPcache)
RUN apt-get update && apt-get install -y --no-install-recommends \
    libicu-dev \
    libzip-dev \
    libsqlite3-dev \
    unzip \
    && docker-php-ext-install -j"$(nproc)" \
        pdo \
        pdo_mysql \
        pdo_sqlite \
        bcmath \
        intl \
        zip \
        opcache \
    && a2enmod rewrite headers expires deflate \
    && rm -rf /var/lib/apt/lists/*

# Configuracoes de alta performance (PHP OPcache + JIT + Apache Cloud Run)
COPY docker/php-opcache.ini /usr/local/etc/php/conf.d/99-logtrf-opcache.ini
COPY docker/apache-gcp.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

# Copia aplicacao Laravel e ativos publicos da raiz
COPY index.php .htaccess favicon.ico manifest.webmanifest robots.txt sw.js ./
COPY images ./images
COPY icons ./icons
COPY logtrf-app ./logtrf-app

# Injeta vendor otimizado e build Vite fresco dos estagios anteriores
COPY --from=composer-builder /app/logtrf-app/vendor ./logtrf-app/vendor
COPY --from=frontend-builder /app/build ./build

# Ajusta permissoes de storage e bootstrap/cache para www-data
RUN mkdir -p /var/www/html/logtrf-app/storage/framework/cache/data \
    /var/www/html/logtrf-app/storage/framework/sessions \
    /var/www/html/logtrf-app/storage/framework/views \
    /var/www/html/logtrf-app/storage/logs \
    /var/www/html/logtrf-app/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/logtrf-app/storage /var/www/html/logtrf-app/bootstrap/cache /var/www/html/logtrf-app/database \
    && chmod -R 775 /var/www/html/logtrf-app/storage /var/www/html/logtrf-app/bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/logtrf-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/logtrf-entrypoint && chmod +x /usr/local/bin/logtrf-entrypoint

ENV PORT=8080 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr

EXPOSE 8080

ENTRYPOINT ["/usr/local/bin/logtrf-entrypoint"]
