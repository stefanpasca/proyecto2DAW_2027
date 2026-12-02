# Imagen de la aplicacion Educate: PHP 8.4 + Apache sirviendo Laravel

FROM php:8.4-apache

# 1. Extensiones de PHP que necesita Laravel con MySQL
RUN apt-get update \
 && apt-get install -y --no-install-recommends git unzip libzip-dev libicu-dev \
 && docker-php-ext-install pdo_mysql zip intl bcmath opcache \
 && rm -rf /var/lib/apt/lists/*

# 2. Apache sirve la carpeta public/ de Laravel y permite URLs limpias (.htaccess)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
 && a2enmod rewrite

# 3. Composer dentro del contenedor (no hace falta tenerlo en el equipo)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 4. www-data con el mismo UID/GID que el usuario del equipo (evita problemas de permisos en Linux/macOS)
ARG UID=1000
ARG GID=1000
RUN groupmod -o -g ${GID} www-data && usermod -o -u ${UID} -g ${GID} www-data

WORKDIR /var/www/html
