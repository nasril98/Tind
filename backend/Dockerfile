FROM php:8.2-fpm

WORKDIR /app

# Install dependencies
RUN apt-get update && apt-get install -y \
    composer \
    libzip-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_mysql zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Copy project files
COPY . .

# Install PHP dependencies
RUN composer install

# Generate APP key
RUN php artisan key:generate

# Create necessary directories
RUN mkdir -p storage/logs storage/framework/cache storage/framework/sessions \
    && chmod -R 775 storage bootstrap

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0"]
