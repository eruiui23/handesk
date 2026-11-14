FROM php:8.2-fpm-bookworm

ENV COMPOSER_ALLOW_SUPERUSER=1

RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip \
    gettext \
    libxml2-dev \
    libc-client2007e-dev \
    libkrb5-dev \
    libssl-dev \
    libonig-dev \
    netcat-openbsd \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure imap \
        --with-kerberos \
        --with-imap-ssl \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        soap \
        mbstring \
        xml \
        imap

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html/handesk

COPY . /var/www/data
COPY scripts/start.sh /start.sh

RUN chmod +x /start.sh

EXPOSE 9000

ENTRYPOINT ["/start.sh"]
