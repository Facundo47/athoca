FROM php:8.2-apache

# Instala las extensiones de PHP (pdo_mysql no necesita libmysqlclient-dev)
RUN docker-php-ext-install pdo pdo_mysql

# Habilita el módulo de reescritura (por si usas rutas amigables)
RUN a2enmod rewrite

# Copia tu proyecto a la carpeta del servidor
COPY . /var/www/html/

# Permisos para que Apache pueda leer los archivos
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
