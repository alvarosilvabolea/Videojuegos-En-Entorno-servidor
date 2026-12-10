FROM php:8.3-apache

# Extensiones PHP
RUN docker-php-ext-install \
    mysqli \
    pdo \
    pdo_mysql

# Añadir regla rewrite
RUN a2enmod rewrite
COPY rewrite.conf /etc/apache2/conf-available/rewrite.conf
RUN a2enconf rewrite

# Configuración de desarrollo
RUN printf "\
opcache.enable=0\n\
display_errors=On\n\
display_startup_errors=On\n\
error_reporting=E_ALL\n\
date.timezone=Europe/Madrid\n\
" > /usr/local/etc/php/conf.d/99-development.ini

# Directorio de trabajo
WORKDIR /var/www/html

EXPOSE 80
