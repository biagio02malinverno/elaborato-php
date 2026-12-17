# PHP 7.4 + Apache: la stessa generazione di PHP di XAMPP nel 2021, anno dell'elaborato.
# (Con PHP 8.1+ mysqli lancia eccezioni e extract(null) e' un errore fatale: il codice originale non li gestisce.)
FROM php:7.4-apache

RUN docker-php-ext-install mysqli
COPY php.ini /usr/local/etc/php/conf.d/elaborato.ini

# la cartella delle foto profilo deve essere scrivibile da Apache (upload in utente.php)
RUN mkdir -p /var/www/html/immagini && chown -R www-data:www-data /var/www/html
