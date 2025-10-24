FROM php:8.2-fpm-alpine

# Install system dependencies
RUN apk update && apk add --no-cache \
  build-base \
  curl \
  git \
  libpng-dev \
  libzip-dev \
  oniguruma-dev \
  zip \
  unzip \
  mysql-client \
  nodejs \
  npm \
  shadow \
  postgresql-dev \
  postgresql-client

# Install PHP extensions
RUN docker-php-ext-install \
  pdo_mysql \
  mbstring \
  exif \
  pcntl \
  bcmath \
  gd \
  zip \
  pdo_pgsql \
  pgsql

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Create user and set permissions
RUN groupadd -g 1000 www && \
  useradd -u 1000 -ms /bin/bash -g www www

# Create directory and set permissions
RUN mkdir -p /var/www/html && \
  chown -R www:www /var/www/html

# Copy existing application directory permissions
COPY --chown=www:www . /var/www/html

# Change current user to www
USER www

# Set working directory
WORKDIR /var/www/html

# Fix storage permissions on startup
# RUN  chmod -R 775 storage bootstrap/cache && \
#   chown -R www:www storage bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]