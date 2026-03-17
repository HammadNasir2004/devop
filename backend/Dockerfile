FROM php:8.2-apache

RUN docker-php-ext-install mysqli

COPY insert.php /var/www/html/
COPY fetch.php /var/www/html/
