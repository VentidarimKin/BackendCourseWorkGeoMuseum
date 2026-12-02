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

# Каталог загрузок должен быть доступен для записи веб-серверу. Скрипт запуска создаёт его
# и открывает доступ при каждом старте контейнера (код проекта подключается снаружи).
RUN printf '#!/bin/sh\nset -e\nmkdir -p /var/www/html/public/uploads/photos /var/www/html/public/uploads/models\nchmod -R a+rwX /var/www/html/public/uploads\nexec docker-php-entrypoint "$@"\n' > /usr/local/bin/app-entrypoint \
    && chmod +x /usr/local/bin/app-entrypoint
ENTRYPOINT ["app-entrypoint"]
CMD ["apache2-foreground"]
