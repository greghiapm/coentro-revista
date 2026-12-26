# 1. CSS e JavaScript
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY resources resources
COPY app/Enums app/Enums
RUN npm run build

# 2. Dependências do PHP
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

# 3. Site
FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql opcache && a2enmod rewrite headers expires deflate
COPY docker/php.ini /usr/local/etc/php/conf.d/coentro.ini
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/start.sh /usr/local/bin/start
WORKDIR /var/www/html
COPY --from=vendor /app .
COPY --from=assets /app/public/build public/build
RUN chmod +x /usr/local/bin/start && php artisan package:discover && chown -R www-data:www-data storage bootstrap/cache database
CMD ["start"]
