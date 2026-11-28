#!/bin/sh
# Fresh clone has no vendor/ (gitignored) and the bind mount hides the image copy:
# install dependencies + autoloader on first start, then hand over to php-fpm.
set -e
cd /app
if [ ! -f vendor/autoload.php ]; then
    echo "[entrypoint] vendor/ missing - running composer install"
    composer install --no-interaction --prefer-dist
fi
exec "$@"
