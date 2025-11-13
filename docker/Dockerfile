FROM php:8.4-apache
RUN docker-php-ext-install pdo pdo_mysql mysqli && docker-php-ext-enable pdo pdo_mysql
RUN apt-get update && apt-get upgrade -y