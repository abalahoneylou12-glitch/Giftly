# ============================================================
#  GIFTLY — Dockerfile for Render.com
#  PHP 8.2 + Apache + PostgreSQL
# ============================================================

FROM php:8.2-apache

# Install PostgreSQL PHP extension + image support
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libpng-dev \
    libjpeg-dev \
    libwebp-dev \
    zip unzip \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo pdo_pgsql pgsql gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Allow .htaccess overrides
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Set document root to public/ folder
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# Copy project files
COPY . /var/www/html/

# Permissions
RUN mkdir -p /var/www/html/public/assets/uploads/{products,avatars,orders} \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 775 /var/www/html/public/assets/uploads \
    && chmod -R 775 /var/www/html/config

# PHP settings
RUN echo "upload_max_filesize=10M\npost_max_size=12M\nmax_execution_time=60\nmemory_limit=128M" \
    > /usr/local/etc/php/conf.d/giftly.ini

EXPOSE 80
CMD ["apache2-foreground"]
