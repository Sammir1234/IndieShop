FROM php:8.4-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite headers

COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf

RUN printf "upload_max_filesize=2G\npost_max_size=2G\nmax_execution_time=300\nmax_input_time=300\nmemory_limit=256M\n" \
    > /usr/local/etc/php/conf.d/uploads.ini

WORKDIR /var/www/html
