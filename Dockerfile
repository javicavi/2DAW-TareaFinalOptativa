FROM php:8.2-apache
LABEL authors="JaviCavi"

RUN apt update
RUN pecl install xdebug && docker-php-ext-enable xdebug

# Instalación edl driver PDO para Mysql (mucho peso), falta añadir más adelante mysqli
RUN docker-php-ext-install pdo pdo_mysql

# Insntalación del driver PdoMysqli para Mysql
# RUN docker-php-ext-install mysqli

WORKDIR /var/www/html

RUN chown -R www-data:www-data /var/www/html

# (Opcional) Copiar todos los ficheros de nuestro proyecto a la imagen (no recomendable para subir imagenes a docker, públicas)
# COPY . /var/www/html

# Copiar el archivo de configuración de Xdebug personalizado
COPY ./xdebug.ini /usr/local/etc/php/conf.d/docker-xdebug.ini

# Creación de la imagen con el comando, necesita nombreUsuarioDockerHub/nombreImagen .(dondeCogerElFichero) . actualm si no direccion
# docker build -t javicavi/php-apache:8.2 .