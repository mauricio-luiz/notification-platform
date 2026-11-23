FROM php:8.4-fpm

ARG HOST_UID=1000
ARG HOST_GID=1000

# System libraries and PHP extensions for Laravel + PostgreSQL.
# Already bundled in the base image: ctype, curl, dom, fileinfo, mbstring, openssl, pdo, tokenizer, xml.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev libzip-dev unzip \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql pgsql bcmath zip \
    && rm -rf /var/lib/apt/lists/*

# Composer (pinned version, copied from the official image)
COPY --from=composer:2.8 /usr/bin/composer /usr/local/bin/composer

# Non-root user matching the host user, so files written to ./src are owned by you
RUN groupadd --gid "${HOST_GID}" app \
    && useradd --uid "${HOST_UID}" --gid "${HOST_GID}" --create-home --shell /bin/bash app

WORKDIR /var/www/html

USER app
