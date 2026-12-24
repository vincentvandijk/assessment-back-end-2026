set minimum-version := "1.55.0"
set default-list := true

docker-build:
    just docker build --pull --no-cache
    just docker up --detach
    just composer install --no-interaction --prefer-dist --optimize-autoloader

docker-up:
    just docker up --detach

[confirm("Are you sure you want to stop and remove everything created by `docker-up`? [y/N]")]
docker-down *ARGUMENTS:
    just docker down {{ ARGUMENTS }}

docker-run CONTAINER *ARGUMENTS:
    just docker run --rm {{ CONTAINER }} {{ ARGUMENTS }}

docker +ARGUMENTS:
    docker compose {{ ARGUMENTS }}

composer *ARGUMENTS:
    just docker-run php-fpm /usr/bin/composer {{ ARGUMENTS }}

php *ARGUMENTS:
    just docker-run php-fpm /usr/local/bin/php {{ ARGUMENTS }}
