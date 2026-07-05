# ─────────────────────────────────────────────
# STAGE 1: NODE BUILDER
# Tujuan: compile Tailwind CSS + Vite assets
# ─────────────────────────────────────────────
FROM node:22-alpine AS node-builder

WORKDIR /app

COPY package.json package-lock.json ./

RUN npm ci --prefer-offline

COPY resources/ ./resources/
COPY vite.config.js ./
COPY tailwind.config.js ./

RUN npm run build


# ─────────────────────────────────────────────
# STAGE 2: PHP / COMPOSER BUILDER
# Tujuan: install semua dependency PHP
# ─────────────────────────────────────────────
FROM php:8.2-fpm-alpine AS php-builder

RUN apk add --no-cache \
    linux-headers \
    libpng-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    freetype-dev \
    libxml2-dev \
    libzip-dev \
    oniguruma-dev \
    git \
    unzip

RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg \
    --with-webp

RUN docker-php-ext-install \
    pdo_mysql \
    gd \
    zip \
    xml \
    mbstring \
    bcmath \
    pcntl \
    opcache

RUN apk add --no-cache $PHPIZE_DEPS \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del $PHPIZE_DEPS

COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

COPY docker/php/php.dev.ini /usr/local/etc/php/conf.d/custom.ini

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install \
    --no-interaction \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

# ─────────────────────────────────────────────
# STAGE 3: DEVELOPMENT
# ─────────────────────────────────────────────
FROM php-builder AS development
RUN composer install \
    --prefer-dist \
    --no-interaction \
    --no-scripts

WORKDIR /var/www/html
RUN apk add --no-cache freetype libpng libjpeg-turbo libwebp libxml2 libzip oniguruma
COPY --from=php-builder /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=php-builder /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/
COPY docker/php/php.dev.ini /usr/local/etc/php/conf.d/custom.ini
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 9000
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

# ─────────────────────────────────────────────
# STAGE 4: FINAL IMAGE
# ─────────────────────────────────────────────
FROM php:8.2-fpm-alpine AS final

RUN apk add --no-cache \
    freetype \
    libpng \
    libjpeg-turbo \
    libwebp \
    libxml2 \
    libzip \
    oniguruma

COPY --from=php-builder /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=php-builder /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/

COPY docker/php/php.prod.ini /usr/local/etc/php/conf.d/custom.ini

COPY --from=php-builder /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN cd /tmp && composer install \
    --no-dev --no-interaction --no-scripts --prefer-dist --optimize-autoloader \
    --working-dir=/var/www/html

# COPY --from=php-builder /app/vendor ./vendor

COPY --from=node-builder /app/public/build ./public/build

# RUN mkdir -p \
#     /var/www/html/storage/app/public \
#     /var/www/html/storage/framework/cache/data \
#     /var/www/html/storage/framework/sessions \
#     /var/www/html/storage/framework/views \
#     /var/www/html/storage/logs \
#     /var/www/html/bootstrap/cache

RUN mkdir -p storage/app/public storage/framework/cache/data \
    storage/framework/sessions storage/framework/views \
    storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]