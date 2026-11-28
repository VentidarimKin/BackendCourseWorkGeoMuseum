# Образ веб-службы: Apache + PHP (официальный образ php, вариант apache)
FROM php:8.5-apache

# Драйвер PDO для PostgreSQL (нужна клиентская библиотека libpq)
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Настройки PHP: на время разработки берём php.ini-development (ошибки видны на странице).
# Перед сдачей проекта заменить на php.ini-production.
RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
COPY docker/php/app.ini $PHP_INI_DIR/conf.d/app.ini

# Корень сайта: каталог public, все несуществующие адреса уходят в index.php
COPY docker/apache/vhost.conf /etc/apache2/sites-available/000-default.conf
