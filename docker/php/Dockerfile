# Laravel-ready Alpine-based PHP image
FROM php:8.3-fpm-alpine

# Install Composer globally (multi-stage efficient strategy)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set the working directory for Laravel app
WORKDIR /var/www/html

# Install system dependencies, timezone setup, and PHP extensions
RUN apk add --no-cache \
    git \
    bash \
    tzdata \
    autoconf \
    build-base \
    libzip-dev \
    mariadb-connector-c-dev \
    $PHPIZE_DEPS \
    && cp /usr/share/zoneinfo/Asia/Dubai /etc/localtime \
    && echo "Asia/Dubai" > /etc/timezone \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && docker-php-ext-install pdo_mysql mysqli zip \
    && apk del autoconf build-base $PHPIZE_DEPS

# Optional: copy custom PHP config (if any)
# COPY ./docker/php/custom.ini /usr/local/etc/php/conf.d/
