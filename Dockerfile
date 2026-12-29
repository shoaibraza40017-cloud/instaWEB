FROM php:8.2-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libcurl4-openssl-dev \
 && docker-php-ext-install curl \
 && rm -rf /var/lib/apt/lists/*

# .htaccess support
RUN a2enmod rewrite headers \
 && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# session path writable
RUN echo "session.save_path=/tmp" > /usr/local/etc/php/conf.d/zz-session.ini

COPY . /var/www/html/

# root pe login page + data folder
RUN cp /var/www/html/login.html /var/www/html/index.html \
 && mkdir -p /var/www/html/data \
 && touch /var/www/html/data/logins.jsonl \
 && chown -R www-data:www-data /var/www/html/data

# Render ka port
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
 && sed -i 's/:80/:10000/' /etc/apache2/sites-enabled/000-default.conf

EXPOSE 10000
