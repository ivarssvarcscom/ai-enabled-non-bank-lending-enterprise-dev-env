#!/bin/sh
set -eu
composer install --no-interaction --prefer-dist
exec frankenphp run --config /etc/caddy/Caddyfile --adapter caddyfile
