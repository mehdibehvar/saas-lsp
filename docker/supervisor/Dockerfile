FROM php:8.1-fpm

WORKDIR /var/www

RUN docker-php-ext-install pdo pdo_mysql

RUN apt-get update && \
    apt-get install -y supervisor nano && \
    mkdir -p /etc/supervisor/logs

#COPY ./supervisord.conf /etc/supervisor/conf.d/supervisord.conf

CMD ["/usr/bin/supervisord", "-n", "-c",  "/etc/supervisor/supervisord.conf"]
