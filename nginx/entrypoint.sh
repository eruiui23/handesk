#!/usr/bin/env bash

set -e

if [ "${APP_ENV:-production}" != "local" ]; then
    certbot --nginx --agree-tos --email "${EMAIL}" --noninteractive --redirect --expand --domains "${DOMAINS}" > /dev/stdout 2>&1 &
    crontab -l > mycron 2>/dev/null || true
    echo '43 6 * * * certbot renew --post-hook "nginx -s reload"' >> mycron
    crontab mycron
    rm mycron
fi

exec nginx -g "daemon off;"
