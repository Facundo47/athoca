FROM php:8.2-apache

# Instala dependencias del sistema necesarias para pdo_mysql
RUN apt-get update && apt-get install -y libmysqlclient-dev

# Instala las extensiones de PHP
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Habilita el módulo de reescritura (por si usas rutas amigables)
RUN a2enmod rewrite

# Copia tu proyecto a la carpeta del servidor
COPY . /var/www/html/

# Permisos para que Apache pueda leer los archivos
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
