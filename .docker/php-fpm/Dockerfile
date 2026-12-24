FROM php:8.6.1-fpm-trixie

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2.11.4 /usr/bin/composer /usr/bin/composer

WORKDIR /app
