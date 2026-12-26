set minimum-version := "1.55.0"
set default-list := true
set positional-arguments := true

# Build images, start the containers and install Composer dependencies
init: docker-build docker-up
    just composer install --no-interaction --prefer-dist --optimize-autoloader
    just migrate

# Apply all pending database migrations
migrate:
    just console doctrine:migrations:migrate --no-interaction

# Initialize missing budgets for active decisions for the current year
initialize-budgets:
    just console app:decision:initialize-annual-budgets

# Load the eight ride booking scenarios and initialize their annual budgets
[confirm("Replace all application data in the development database with fixtures? [y/N]")]
fixtures:
    just console doctrine:fixtures:load --env=dev --purger=assessment --no-interaction
    just initialize-budgets

# Build Docker images (pass --no-cache for a clean build)
docker-build *ARGUMENTS:
    docker compose build --pull "$@"

# Start the containers in the background
docker-up *ARGUMENTS:
    docker compose up --detach "$@"

# Stop and remove the containers and project network
[confirm("Stop and remove the containers and project network? [y/N]")]
docker-down *ARGUMENTS:
    docker compose down "$@"

# Run a one-off command in a Docker Compose service
docker-run CONTAINER *ARGUMENTS:
    docker compose run --rm "$@"

# Run a Docker Compose command
docker +ARGUMENTS:
    docker compose "$@"

# Run Composer in the PHP container
composer *ARGUMENTS:
    docker compose run --rm php-fpm /usr/bin/composer "$@"

# Run a Symfony console command in the PHP container
console *ARGUMENTS:
    docker compose run --rm php-fpm /usr/local/bin/php bin/console "$@"

# Run PHP in the PHP container
php *ARGUMENTS:
    docker compose run --rm php-fpm /usr/local/bin/php "$@"
