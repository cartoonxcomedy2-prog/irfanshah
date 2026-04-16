FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli \
    && a2enmod rewrite headers

WORKDIR /var/www/html

COPY . /var/www/html
COPY docker/start-apache.sh /usr/local/bin/start-apache.sh

RUN chmod +x /usr/local/bin/start-apache.sh \
    && mkdir -p /var/www/html/uploads/complaints \
    && mkdir -p /var/www/html/uploads/gallery \
    && mkdir -p /var/www/html/uploads/hero-slides \
    && mkdir -p /var/www/html/uploads/settings \
    && chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 775 /var/www/html/uploads

EXPOSE 10000

CMD ["/usr/local/bin/start-apache.sh"]
