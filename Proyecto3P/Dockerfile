FROM php:8.2-apache

RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && apt-get clean

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

ENV PORT=10000
EXPOSE 10000

CMD ["/bin/sh", "-c", "sed -i \"s/80/$PORT/g\" /etc/apache2/sites-enabled/000-default.conf /etc/apache2/ports.conf && apache2-foreground"]