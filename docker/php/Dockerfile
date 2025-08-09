FROM php:8.2-fpm

RUN groupadd -g 1000 appuser && useradd -u 1000 -g appuser -m appuser \
&& apt-get update  \
&& apt-get install -y --no-install-recommends \
    ca-certificates \
    curl \
    git \
    libpq-dev \
    libzip-dev \
    unzip \
    wget \
    zip \
&& curl --proto "=https" -fsSL https://deb.nodesource.com/setup_18.x | bash - \
&& apt-get install -y  --no-install-recommends nodejs \
&& npm install -g --ignore-scripts yarn \
&& wget -O /usr/local/share/ca-certificates/lets-encrypt-r3.crt https://letsencrypt.org/certs/lets-encrypt-r3.pem \
&& update-ca-certificates \
&& docker-php-ext-install pdo pdo_pgsql zip \
&& apt-get clean  \
&& rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

USER appuser

WORKDIR /var/www/html
