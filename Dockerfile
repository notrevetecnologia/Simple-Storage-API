FROM php:8.3-apache

RUN a2enmod rewrite headers \
    && echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf \
    && echo 'DirectoryIndex index.php' >> /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

COPY . /var/www/html/
COPY ./public /var/www/html/public

RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && { \
      echo 'upload_max_filesize=512M'; \
      echo 'post_max_size=512M'; \
      echo 'memory_limit=512M'; \
      echo 'max_execution_time=300'; \
    } > /usr/local/etc/php/conf.d/uploads.ini \
    && mkdir -p /var/www/html/storage/files /var/www/html/storage/data \
    && chown -R www-data:www-data /var/www/html/storage

WORKDIR /var/www/html/public
EXPOSE 80
