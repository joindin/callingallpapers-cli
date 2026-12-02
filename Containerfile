# Copyright (c) The callingallpapers.com Developer Team
#
# Permission is hereby granted, free of charge, to any person obtaining a copy
# of this software and associated documentation files (the "Software"), to deal
# in the Software without restriction, including without limitation the rights
# to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
# copies of the Software, and to permit persons to whom the Software is
# furnished to do so, subject to the following conditions:
#
# The above copyright notice and this permission notice shall be included in
# all copies or substantial portions of the Software.
#
# THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
# IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
# FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
# AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
# LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
# OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
# THE SOFTWARE.

# base:  PHP CLI with what the CLI needs at runtime.
# dev:   base + Composer and tools for running the tests (compose.yml).
# build: installs the production dependencies.
# prod:  the image that runs on the server.
#
# The prod image is built from a `git archive` of the repo (see
# .gitattributes).

FROM php:8.6-cli-alpine AS base

# mbstring needs the oniguruma library. Build with the -dev package,
# then keep only the runtime library.
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS oniguruma-dev \
    && docker-php-ext-install mbstring \
    && apk add --no-cache oniguruma \
    && apk del .build-deps

# dom, json and libxml are part of the image.
RUN php -m | grep -qx dom \
    && php -m | grep -qx libxml \
    && php -m | grep -qx mbstring

WORKDIR /app

FROM base AS dev

RUN apk add --no-cache git unzip

COPY --from=composer:2.11 /usr/bin/composer /usr/local/bin/composer

FROM base AS build

RUN apk add --no-cache git unzip

COPY --from=composer:2.11 /usr/bin/composer /usr/local/bin/composer

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-autoloader --no-scripts \
    --no-interaction --no-progress
COPY src ./src
RUN composer dump-autoload --no-dev --optimize --classmap-authoritative

FROM base AS prod

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY . ./
COPY --from=build /app/vendor ./vendor

# Settings come from CAP_* environment variables; a mounted
# config/callingallpapers.ini is read as fallback.
# The command is the argument, e.g. `parseCfPs:confs.tech`.
ENTRYPOINT ["bin/callingallpapers"]
