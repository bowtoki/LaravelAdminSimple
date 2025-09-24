FROM php:8.1-fpm

# Set working directory
WORKDIR /var/www

# Installing dependencies
RUN apt-get update && apt-get install -y --no-install-recommends \
    build-essential \
    default-mysql-client \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libmagickwand-dev \
    libzip-dev \
    libonig-dev \
    locales \
    zip \
    ffmpeg \
    jpegoptim optipng pngquant gifsicle \
    supervisor \
    && pecl install imagick

RUN apt-get update && apt-get install -y git \
    && git clone https://github.com/aerospike/aerospike-client-php.git /tmp/aerospike \
    && rm -rf /tmp/aerospike/.git

RUN apt-get install -y ghostscript
RUN apt-get install -yqq poppler-utils
RUN apt-get update
# RUN apt-get install -y unoconv

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Installing extensions with WebP support
RUN apt-get update && apt-get install -y \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libwebp-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install pdo_mysql mbstring zip exif pcntl bcmath opcache gd
RUN docker-php-ext-enable imagick

# Cài đặt Node.js 20
RUN curl -sL https://deb.nodesource.com/setup_20.x | bash -
RUN apt-get install -y nodejs
# RUN apt-get install -y yarn

WORKDIR /var/www

# Add user for laravel application
RUN groupadd -g 1000 www
RUN useradd -u 1000 -ms /bin/bash -g www www

RUN mkdir -p /var/log/supervisor && chown www:www /var/log/supervisor

# Change current user to www
USER www

# Expose port 9000 and start php-fpm server
EXPOSE 9000

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf", "-n"]
