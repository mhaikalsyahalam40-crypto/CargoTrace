#!/bin/sh
set -e

APP_PORT="${PORT:-8000}"
echo "Starting CargoTrace (Nginx + PHP-FPM) on port ${APP_PORT}..."

cat <<EOF > /etc/nginx/sites-available/default
server {
    listen ${APP_PORT} default_server;
    listen [::]:${APP_PORT} default_server;

    root /app/public;
    index index.php index.html;

    client_max_body_size 20M;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name;
        fastcgi_pass 127.0.0.1:9000;
    }

    location ~ /\.ht {
        deny all;
    }
}
EOF

php artisan config:clear
php artisan migrate --force
php artisan db:seed --force

php-fpm -D
nginx -t
exec nginx -g "daemon off;"
