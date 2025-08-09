FROM php:8.4-apache

# Apache modules your app uses
RUN a2enmod rewrite headers expires

# PHP extensions your app needs
RUN apt-get update \
 && apt-get install -y libicu-dev libzip-dev libpng-dev libjpeg-dev libfreetype6-dev \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install pdo_mysql mysqli mbstring intl zip gd

# Composer inside the container
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Dev vhost that honors .htaccess
COPY vhost.conf /etc/apache2/sites-available/000-default.conf

