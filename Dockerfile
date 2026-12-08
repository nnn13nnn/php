FROM php:8.2-apache

# Εγκατάσταση drivers για PostgreSQL και MySQL
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql mysqli pdo_mysql
# Απαραίτητο για να μπει στο internet
COPY . /var/www/html/

# Ενεργοποίηση θύρας 
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf
