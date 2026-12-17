FROM php:8.5-cli

# OS and required software updates
RUN apt-get update && \
    apt-get install -y git zip unzip && \
    rm -rf /var/lib/apt/lists/*

WORKDIR /app

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Install packages
COPY composer.json composer.lock /app/
RUN composer install --no-interaction --no-scripts --no-autoloader

# Copy over app
COPY ./ /app/
RUN composer dump-autoload

# Run tests
CMD ["vendor/bin/phpunit"]
