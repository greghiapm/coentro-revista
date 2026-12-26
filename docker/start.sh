#!/bin/sh
set -e
cd /var/www/html
export PORT="${PORT:-8080}"
sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
# Poucos processos, para caber em 512 MB
printf '<IfModule mpm_prefork_module>\nStartServers 2\nMinSpareServers 1\nMaxSpareServers 3\nMaxRequestWorkers 8\nMaxConnectionsPerChild 500\n</IfModule>\n' > /etc/apache2/mods-available/mpm_prefork.conf

php artisan config:cache
php artisan route:cache
php artisan view:cache

if [ "$DEMO_MODE" = "true" ] && [ "$DB_CONNECTION" = "sqlite" ]; then
    # Demonstração: banco em arquivo, refeito ao ligar e depois a cada hora.
    # O novo banco é montado à parte e trocado de uma vez, sem tirar o site do ar.
    build_demo() {
        rm -f /tmp/novo.sqlite && touch /tmp/novo.sqlite
        # O config em cache aponta para o banco atual; este comando usa outro.
        APP_CONFIG_CACHE=/tmp/config-demo.php DB_DATABASE=/tmp/novo.sqlite php artisan migrate:fresh --seed --force --quiet \
            && cp /tmp/novo.sqlite "$DB_DATABASE.novo" && chown www-data:www-data "$DB_DATABASE.novo" && mv "$DB_DATABASE.novo" "$DB_DATABASE"
    }
    build_demo
    (while sleep 3600; do build_demo || echo 'Falha ao restaurar a demonstração'; done) &
else
    php artisan migrate --force
fi

php artisan storage:link --quiet || true
chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground
