FROM php:8.2-fpm

ARG xdebug_version=xdebug-3.3.2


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
&& rm -rf /var/lib/apt/lists/* \
&& pecl install ${apcu_version} ${xdebug_version} \
&& docker-php-ext-enable xdebug \
&& echo "zend_extension=xdebug.so" > /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
&& echo "xdebug.mode=coverage" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
&& echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini



COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

USER appuser

WORKDIR /var/www/html
