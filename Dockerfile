FROM php:8.0-apache
RUN a2enmod rewrite
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli
RUN touch /usr/local/etc/php/conf.d/uploads.ini
