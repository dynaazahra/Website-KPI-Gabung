# Image produksi Website KPI: HTTP 8080, UID 10001, filesystem hanya-baca saat berjalan (lihat DEPLOY.md).
# Vite tidak di-build: belum ada halaman yang memakai @vite (aset lewat CDN).
FROM composer:2 AS pustaka
WORKDIR /a
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-req=ext-pcntl
COPY . .
RUN composer dump-autoload --no-dev --optimize --no-scripts

FROM php:8.4-apache
RUN docker-php-ext-install -j2 pdo_mysql opcache 2>/dev/null || docker-php-ext-install -j2 pdo_mysql
RUN a2enmod rewrite remoteip && printf 'Listen 8080\n' > /etc/apache2/ports.conf
COPY --chmod=644 deploy/apache.conf /etc/apache2/sites-available/000-default.conf
COPY --chmod=644 deploy/php.ini /usr/local/etc/php/conf.d/zz-kpi.ini
COPY --chmod=755 deploy/mulai.sh /usr/local/bin/mulai
WORKDIR /var/www/html
COPY --from=pustaka /a .
RUN rm -rf storage/framework/* bootstrap/cache/*.php public/hot public/storage && mkdir -p storage/app storage/framework storage/logs bootstrap/cache && chmod -R a+rX /var/www/html
ENV APACHE_RUN_DIR=/tmp APACHE_LOCK_DIR=/tmp APACHE_PID_FILE=/tmp/apache.pid LOG_CHANNEL=stderr
USER 10001:10001
EXPOSE 8080
ENTRYPOINT ["mulai"]
CMD ["apache2-foreground"]
