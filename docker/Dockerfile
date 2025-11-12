# 1. Imagem base do PHP (use uma versão recente)
FROM php:8.2-fpm-alpine

# 2. Diretório de trabalho
WORKDIR /var/www/html

# 3. Instala dependências do sistema e extensões do PHP
RUN apk add --no-cache \
    nginx \
    git \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    sqlite-dev \
    oniguruma-dev # Para mbstring
    
RUN docker-php-ext-install \
    pdo_sqlite \
    mbstring \
    exif \
    pcntl \
    zip \
    gd

# 4. Instala o Composer (gerenciador de pacotes do PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Define o usuário (nginx vem com 'alpine', mas 'www-data' é mais comum)
# Vamos usar o usuário padrão 'nginx' que o Alpine FPM usa
RUN chown -R nginx:nginx /var/www/html

USER nginx

# Expõe a porta 9000 para o Nginx se comunicar (interno)
EXPOSE 9000

# Comando padrão para iniciar o PHP-FPM
CMD ["php-fpm"]