#!/bin/sh
# storage/framework dan bootstrap/cache kosong setiap container mulai (tmpfs), jadi foldernya dibuat lagi.
set -e
cd /var/www/html
mkdir -p storage/framework/views storage/framework/sessions storage/framework/cache/data storage/app/public storage/app/private
exec docker-php-entrypoint "$@"
