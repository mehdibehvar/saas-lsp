FROM php:8.1-fpm

WORKDIR /var/www

RUN apt-get update && \
    apt-get install -y \
    supervisor \
    nano  \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libgmp-dev \
    libonig-dev \
    libwebp-dev \
    libxpm-dev \
    && mkdir -p /etc/supervisor/logs

COPY install_extensions.sh /var/www
RUN chmod +x install_extensions.sh && \
    sh install_extensions.sh

RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp --with-xpm \
    && docker-php-ext-install mbstring zip exif pcntl gd gmp bcmath

CMD ["/usr/bin/supervisord", "-n", "-c",  "/etc/supervisor/supervisord.conf"]
