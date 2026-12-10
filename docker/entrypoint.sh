#!/bin/sh
set -e

# Render sets PORT for web services (defaults to 80 for local docker runs).
PORT="${PORT:-80}"

# The Reverb websocket service uses the same image but must never run
# migrations or serve HTTP; it only handles connections on $PORT.
if [ "${APP_ROLE:-web}" = "reverb" ]; then
    php artisan config:clear >/dev/null 2>&1 || true
    exec php artisan reverb:start --host=0.0.0.0 --port="$PORT"
fi

# Apache listens on the port Render routes to.
sed -ri "s/^Listen [0-9]+$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan config:clear >/dev/null 2>&1 || true

# The external database can be briefly unreachable while the service starts.
attempt=1
until php artisan migrate --force; do
    if [ "$attempt" -ge 5 ]; then
        echo "Database migration failed after ${attempt} attempts; stopping."
        exit 1
    fi
    echo "Migration attempt ${attempt} failed; retrying in 5s..."
    attempt=$((attempt + 1))
    sleep 5
done

php artisan storage:link >/dev/null 2>&1 || true
php artisan optimize

exec apache2-foreground
