FROM php:8.1-fpm

# Set working directory
WORKDIR /var/www

RUN uname -a
# Install dependencies
RUN apt-get update && apt-get install -y \
    build-essential \
    curl \
    git \
    gifsicle \
    jpegoptim \
    libgmp-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libonig-dev \
    libpng-dev \
    libzip-dev \
    libwebp-dev \
    libxpm-dev \
    libmagickwand-dev \
    locales \
    optipng \
    pngquant \
    libmpc-dev \
    unzip \
    vim \
    ffmpeg \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install Node.js and Yarn
#RUN curl -fsSL https://deb.nodesource.com/setup_16.x | bash - \
#    && curl -sS https://dl.yarnpkg.com/debian/pubkey.gpg | apt-key add - \
#    && echo "deb https://dl.yarnpkg.com/debian/ stable main" | tee /etc/apt/sources.list.d/yarn.list \
#    && apt update && apt install -y \
#    nodejs \
#    yarn

COPY ./docker/install_extensions.sh /var/www
RUN chmod +x install_extensions.sh && \
    sh install_extensions.sh

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp --with-xpm \
    && docker-php-ext-install mbstring zip exif pcntl gd gmp bcmath

# Install PECL extensions
RUN pecl install imagick xdebug \
    && docker-php-ext-enable imagick xdebug

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN apt-get clean \
    && rm -rf /var/lib/apt-get/lists/*

RUN mkdir -p /.composer

# Add Xdebug configuration
COPY ./docker/php/xdebug.ini /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

# Start php-fpm server
CMD ["php-fpm"]
