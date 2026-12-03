FROM dunglas/frankenphp:1-php8.4
RUN install-php-extensions pdo_pgsql intl opcache zip
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY docker/caddy/Caddyfile /etc/caddy/Caddyfile
COPY docker/php/start.sh /usr/local/bin/start-dev
RUN chmod +x /usr/local/bin/start-dev
ENTRYPOINT ["/usr/local/bin/start-dev"]
