# Dockerfile  –  local development / CI image
# Base image intentionally pinned to php:7.4-fpm (outdated)
# AWS Transform should suggest upgrading to php:8.3-fpm

FROM php:8.5-fpm

WORKDIR /app

# Install system dependencies
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

# Copy and install PHP dependencies
COPY composer.json composer.lock* ./
RUN composer install --no-dev --no-interaction --prefer-dist

# Copy application code
COPY src/ ./src/
COPY tests/ ./tests/

ENV APP_ENV=production
ENV APP_REGION=us-east-1

CMD ["php-fpm"]
