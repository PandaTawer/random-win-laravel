FROM php:8.2-cli

ARG UID=1000
ARG GID=1000

WORKDIR /var/www/html

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        libsqlite3-dev \
        unzip \
        libzip-dev \
    && docker-php-ext-install \
        bcmath \
        pdo_mysql \
        pdo_sqlite \
        zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN groupadd --gid "${GID}" laravel \
    && useradd --uid "${UID}" --gid laravel --create-home laravel

USER laravel

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
