FROM node:22-alpine AS assets

WORKDIR /build

COPY package.json package-lock.json ./

RUN npm ci 

COPY resources/ ./resources/
COPY public/ ./public/
COPY app/ ./app/
COPY templates/ ./templates/

RUN npm run build:css


FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

RUN install-php-extensions pdo_mysql

COPY Caddyfile  /etc/caddy/Caddyfile

COPY app/ ./app/
COPY config/database.php ./config/database.php
COPY public/ ./public/
COPY templates/ ./templates/

COPY --from=assets /build/public/assets/css/app.css ./public/assets/css/app.css

ENV PORT=80

CMD [ "frankenphp", "run", "--config", "/etc/caddy/Caddyfile" ]
