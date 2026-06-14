FROM php:8.2-apache

# Instalar dependências SQLite
RUN apt-get update && apt-get install -y --no-install-recommends \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Activar mod_rewrite
RUN a2enmod rewrite

WORKDIR /var/www/html

# Copiar todos os ficheiros do projecto
COPY . /var/www/html/

# Copiar e preparar o entrypoint
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# Permissões base dos ficheiros
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80

# Entrypoint faz setup automático e inicia Apache
ENTRYPOINT ["/entrypoint.sh"]
