FROM php:8.3-apache
WORKDIR /var/www/html

COPY index.php ./
COPY classes/ ./classes/
COPY config/ ./config/
COPY css/ ./css/
COPY image/ ./image/
COPY include/ ./include/
COPY module/ ./module/

COPY bookstore.sqlite3 /opt/bookstore.sqlite3
ENV BOOKSTORE_DB=/opt/bookstore.sqlite3
