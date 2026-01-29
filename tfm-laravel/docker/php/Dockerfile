FROM php:8.3-fpm-alpine

# Dependencias del sistema
RUN apk add --no-cache \
    bash curl git unzip icu-dev oniguruma-dev libzip-dev \
    mariadb-dev \
    nodejs npm \
    $PHPIZE_DEPS

# Extensiones PHP necesarias para Laravel (MySQL)
RUN docker-php-ext-install \
    intl mbstring zip pdo pdo_mysql

# Redis extension (opcional pero recomendable si usas Redis)
RUN pecl install redis \
  && docker-php-ext-enable redis

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Config PHP
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini

# Usuario no root (recomendado)
RUN addgroup -g 1000 www && adduser -G www -g www -s /bin/sh -D -u 1000 www
USER www

WORKDIR /var/www
