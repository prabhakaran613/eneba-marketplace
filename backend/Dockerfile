FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

ENV PORT=10000
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# The upstream PHP Apache image may use either a literal document root
# or the APACHE_DOCUMENT_ROOT variable in its virtual-host templates.
RUN for f in /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf; do \
      sed -ri 's!\$\{APACHE_DOCUMENT_ROOT\}!/var/www/html/public!g; s!/var/www/html!/var/www/html/public!g' "$f"; \
    done \
    && sed -ri 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && printf '\n<Directory /var/www/html/public>\n    Options FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\n' >> /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html/

# SQLite database files are stored here; mount a persistent Render disk here.
RUN mkdir -p /var/www/html/data \
    && chown -R www-data:www-data /var/www/html/data

EXPOSE 10000
CMD ["apache2-foreground"]
