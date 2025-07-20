# Use a specific, lightweight Alpine base image for security and speed
FROM php:8.3-fpm-alpine

# Install Composer globally using the recommended multi-stage build method
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install persistent system dependencies and PHP extensions in a single RUN command to optimize layers
RUN apk add --no-cache \
        git \
        autoconf \
        build-base \
        libzip-dev \
        mariadb-connector-c-dev \
        $PHPIZE_DEPS \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && docker-php-ext-install pdo_mysql mysqli zip \
    && apk del autoconf build-base $PHPIZE_DEPS

# Set the working directory for the application
WORKDIR /var/www/html
