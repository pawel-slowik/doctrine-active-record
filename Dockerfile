FROM php:8.5-cli-trixie

RUN apt-get update

RUN apt-get install -y unzip git

RUN docker-php-ext-install pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /app
