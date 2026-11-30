#!/bin/sh
set -e

APP_PORT="${PORT:-8080}"
echo "Starting CargoTrace on port ${APP_PORT}..."

printf "Listen %s\n" "${APP_PORT}" > /etc/apache2/ports.conf

cat <<EOF > /etc/apache2/sites-available/000-default.conf
<VirtualHost *:${APP_PORT}>
    DocumentRoot /app/public
    <Directory /app/public>
        AllowOverride All
        Require all granted
    </Directory>
    ErrorLog \${APACHE_LOG_DIR}/error.log
    CustomLog \${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

php artisan config:clear
php artisan migrate --force
php artisan db:seed --force

exec apache2-foreground
