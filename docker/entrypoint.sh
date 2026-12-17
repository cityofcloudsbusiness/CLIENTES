#!/usr/bin/env bash
set -euo pipefail

APP_PORT="${PORT:-8080}"
LARAVEL_DIR="/var/www/html/logtrf-app"

# Ajusta Apache para escutar na porta dinamica $PORT do Google Cloud Run
sed -i "s/Listen 80/Listen ${APP_PORT}/g" /etc/apache2/ports.conf
sed -i "s/\${PORT}/${APP_PORT}/g" /etc/apache2/sites-available/000-default.conf

# Se usar SQLite em ambiente efemero/teste no Cloud Run, garante que o arquivo exista
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    SQLITE_FILE="${DB_DATABASE:-${LARAVEL_DIR}/database/database.sqlite}"
    if [ ! -f "${SQLITE_FILE}" ]; then
        touch "${SQLITE_FILE}"
        chown www-data:www-data "${SQLITE_FILE}"
        chmod 664 "${SQLITE_FILE}"
    fi
fi

# Descobre pacotes e gera caches de configuracao, rotas e views no boot
php "${LARAVEL_DIR}/artisan" package:discover --ansi || true
php "${LARAVEL_DIR}/artisan" config:cache
php "${LARAVEL_DIR}/artisan" route:cache
php "${LARAVEL_DIR}/artisan" view:cache

# Opcional: ativa migrations + seed inicial se RUN_MIGRATIONS=true
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php "${LARAVEL_DIR}/artisan" migrate --force
    if [ "${RUN_INITIAL_SEED:-false}" = "true" ]; then
        php "${LARAVEL_DIR}/artisan" db:seed --force || true
    fi
fi

exec apache2-foreground
