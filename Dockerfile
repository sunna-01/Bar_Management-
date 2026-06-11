FROM php:8.2-apache

# Installer les dépendances système nécessaires pour GD et autres extensions
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libz-dev \
    libwebp-dev \
    libxpm-dev \
    libonig-dev \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) gd \
    && docker-php-ext-install pdo pdo_mysql bcmath zip mbstring

# Activer mod_rewrite pour les routes Laravel
RUN a2enmod rewrite

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copier TOUT le code d'abord
COPY . /var/www/html

WORKDIR /var/www/html

# Installer les dépendances PHP (maintenant que artisan existe)
RUN composer install --no-interaction --no-dev --prefer-dist

# Donner les permissions nécessaires à Laravel
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# Rediriger Apache vers le dossier public de Laravel
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

EXPOSE 80