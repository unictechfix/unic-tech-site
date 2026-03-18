# --- Stage 1: Build Assets (Front-end) ---
FROM node:18-alpine as asset-builder
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run prod

# --- Stage 2: Production PHP Environment ---
FROM php:8.1-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    libicu-dev \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip intl

# Enable mod_rewrite
RUN a2enmod rewrite

# Setup DocumentRoot (Surgical approach to avoid MPM configuration corruption)
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

# Set working directory
WORKDIR /var/www/html

# Prepare Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./

# Install Dependencies (Safely)
# We use --ignore-platform-reqs because of strict version checks in older Laravel projects
RUN composer install \
    --no-interaction \
    --no-dev \
    --optimize-autoloader \
    --ignore-platform-reqs

# Copy full application
COPY . .

# Copy built assets
COPY --from=asset-builder /app/public /var/www/html/public

# Set permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage \
    && chmod -R 775 /var/www/html/bootstrap/cache

# Railway/Dynamic Port Support
# If PORT is not provided, default to 80
ENV PORT=80
EXPOSE ${PORT}

# Update Apache to listen on the dynamic PORT
RUN sed -i "s/Listen 80/Listen \${PORT}/g" /etc/apache2/ports.conf && \
    sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:\${PORT}>/g" /etc/apache2/sites-available/*.conf

# Final Cleanup & Optimization (Optional)
# Uncomment these if you want to cache on every build
# RUN php artisan config:cache && php artisan route:cache && php artisan view:cache

CMD ["apache2-foreground"]