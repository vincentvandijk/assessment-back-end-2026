FROM php:8.5-fpm-trixie

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev libonig5 unzip \
    && docker-php-ext-install mbstring pdo_mysql \
    && apt-get purge -y libonig-dev \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2.11.4 /usr/bin/composer /usr/bin/composer

WORKDIR /app
