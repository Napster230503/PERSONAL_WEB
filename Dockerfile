# syntax=docker/dockerfile:1
FROM php:8.2-apache-bookworm AS php-runtime

RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates libicu-dev \
    && docker-php-ext-install -j2 intl mysqli pdo_mysql \
    && php -r 'foreach (["intl", "mbstring", "mysqli", "pdo_mysql", "curl", "fileinfo", "openssl"] as $ext) { if (!extension_loaded($ext)) { fwrite(STDERR, "$ext missing\n"); exit(1); } }' \
    && rm -rf /var/lib/apt/lists/*

FROM php-runtime AS dependencies
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
RUN apt-get update && apt-get install -y --no-install-recommends unzip
WORKDIR /build
COPY composer.* ./
COPY system/ system/
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && composer check-platform-reqs --no-dev

FROM php-runtime
ENV PORT=10000 \
    CI_ENVIRONMENT=production \
    cookie_secure=true \
    database_default_encrypt_ssl_ca=/etc/ssl/certs/ca-certificates.crt \
    database_default_encrypt_ssl_verify=true

COPY <<'APACHE' /etc/apache2/ports.conf
Listen 0.0.0.0:${PORT}
APACHE

COPY <<'APACHE' /etc/apache2/sites-available/000-default.conf
<VirtualHost *:${PORT}>
    DocumentRoot /var/www/html/public
    <Directory /var/www/html/public>
        Options -Indexes +FollowSymLinks
        AllowOverride FileInfo Options
        Require all granted
    </Directory>
</VirtualHost>
APACHE

COPY <<'APACHE' /etc/apache2/conf-available/portfolio.conf
ServerName localhost
ServerTokens Prod
ServerSignature Off
TraceEnable Off
<IfModule mpm_prefork_module>
    StartServers 1
    MinSpareServers 1
    MaxSpareServers 2
    MaxRequestWorkers 3
    MaxConnectionsPerChild 500
</IfModule>
APACHE

RUN a2enmod rewrite \
    && a2enconf portfolio \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf '%s\n' 'expose_php=Off' 'memory_limit=96M' 'opcache.memory_consumption=64' > "$PHP_INI_DIR/conf.d/portfolio.ini" \
    && apache2ctl configtest

WORKDIR /var/www/html
COPY app/ app/
COPY public/ public/
COPY system/ system/
COPY --from=dependencies /build/vendor/ vendor/
RUN mkdir -p writable/cache writable/debugbar writable/logs writable/session writable/uploads \
    && chown root:root /var/www/html \
    && chmod 0755 /var/www/html \
    && chown -R www-data:www-data writable \
    && chmod -R u=rwX,g=rX,o= writable

EXPOSE 10000
