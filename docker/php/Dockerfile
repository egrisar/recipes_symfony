FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    ca-certificates \
    curl \
    git \
    libpq-dev \
    libzip-dev \
    unzip \
    wget \
    zip \
&& curl -fsSL https://deb.nodesource.com/setup_18.x | bash - \
&& apt-get install -y nodejs \
&& npm install -g yarn \
&& wget -O /usr/local/share/ca-certificates/lets-encrypt-r3.crt https://letsencrypt.org/certs/lets-encrypt-r3.pem \
&& update-ca-certificates \
&& docker-php-ext-install pdo pdo_pgsql zip \
&& apt-get clean  \
&& rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
