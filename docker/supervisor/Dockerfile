FROM php:8.1-fpm

WORKDIR /var/www

RUN apt-get update && \
    apt-get install -y supervisor nano && \
    mkdir -p /etc/supervisor/logs

COPY install_extensions.sh /var/www
RUN chmod +x install_extensions.sh && \
    sh install_extensions.sh

CMD ["/usr/bin/supervisord", "-n", "-c",  "/etc/supervisor/supervisord.conf"]
