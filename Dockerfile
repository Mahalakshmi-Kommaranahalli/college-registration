FROM php:8.2-apache

# Install mbstring if missing and enable Apache rewrite & headers modules
RUN a2enmod rewrite headers

# Configure recommended PHP upload & security settings
RUN { \
        echo 'upload_max_filesize = 4M'; \
        echo 'post_max_size = 8M'; \
        echo 'memory_limit = 128M'; \
        echo 'expose_php = Off'; \
        echo 'session.use_strict_mode = 1'; \
        echo 'display_errors = Off'; \
        echo 'log_errors = On'; \
    } > /usr/local/etc/php/conf.d/portal.ini

# Allow .htaccess overrides inside /var/www/html
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html

COPY . /var/www/html/
COPY docker/start.sh /usr/local/bin/start.sh

# Normalize line endings in case repo was checked out on Windows, prepare writable data dir
RUN sed -i 's/\r$//' /usr/local/bin/start.sh \
    && chmod +x /usr/local/bin/start.sh \
    && mkdir -p /var/www/html/data \
    && chown -R www-data:www-data /var/www/html/data \
    && chmod 750 /var/www/html/data

ENV PORT=8080
EXPOSE 8080

CMD ["/usr/local/bin/start.sh"]
