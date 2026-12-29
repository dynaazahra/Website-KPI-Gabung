#!/bin/bash
# Menjalankan image dengan batas yang sama seperti di PC, lalu migrasi ke MariaDB kosong. Pakai: periksa-image.sh <image>
set -euo pipefail
I=$1; J=periksa-$$; KUNCI="base64:$(head -c 32 /dev/urandom | base64)"
bersih(){ docker rm -f $J-app $J-db >/dev/null 2>&1 || true; docker network rm $J >/dev/null 2>&1 || true; }
trap bersih EXIT
[ "$(docker image inspect -f '{{.Size}}' "$I")" -le 1500000000 ] || { echo "GAGAL: image lebih dari 1,5 GB"; exit 1; }
[ "$(docker image inspect -f '{{len .Config.Volumes}}' "$I")" = 0 ] || { echo "GAGAL: image memakai VOLUME"; exit 1; }
docker network create --internal $J >/dev/null
docker run -d --name $J-db --network $J --network-alias db -e MARIADB_DATABASE=aplikasi -e MARIADB_USER=aplikasi -e MARIADB_PASSWORD=uji -e MARIADB_RANDOM_ROOT_PASSWORD=1 mariadb:11.4 >/dev/null
BATAS=(--network $J --user 10001:10001 --read-only --cap-drop ALL --security-opt no-new-privileges --memory 896m --pids-limit 200
  --tmpfs /tmp:uid=10001,gid=10001 --tmpfs /var/www/html/storage/framework:uid=10001,gid=10001 --tmpfs /var/www/html/bootstrap/cache:uid=10001,gid=10001 --tmpfs /var/www/html/storage/app:uid=10001,gid=10001
  -e APP_ENV=production -e "APP_KEY=$KUNCI" -e LOG_CHANNEL=stderr -e DB_CONNECTION=mariadb -e DB_HOST=db -e DB_DATABASE=aplikasi -e DB_USERNAME=aplikasi -e DB_PASSWORD=uji -e SESSION_DRIVER=database -e CACHE_STORE=database)
docker run -d --name $J-app "${BATAS[@]}" "$I" >/dev/null
for _ in $(seq 30); do docker exec $J-app php -r 'exit(@file_get_contents("http://127.0.0.1:8080/up")===false?1:0);' 2>/dev/null && S=1 && break; sleep 1; done
[ "${S:-}" = 1 ] || { docker logs --tail 40 $J-app; echo "GAGAL: /up tidak menjawab 200"; exit 1; }
echo "LULUS: /up"
for _ in $(seq 60); do docker exec $J-db healthcheck.sh --connect --innodb_initialized >/dev/null 2>&1 && break; sleep 1; done
docker run --rm "${BATAS[@]}" "$I" php artisan migrate --force || { echo "GAGAL: migrasi database dari kosong"; exit 1; }
echo "LULUS: migrasi database dari kosong"
