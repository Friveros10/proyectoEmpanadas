FROM php:8.2-apache

# Instalar dependencias del sistema y extensiones necesarias
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    libicu-dev \
    libcurl4-openssl-dev \
    && docker-php-ext-install intl curl mysqli pdo pdo_mysql

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Crear el directorio de trabajo y asignar permisos
WORKDIR /var/www/html

# Copiar el archivo de configuración de Apache para que apunte a /public
RUN echo '<VirtualHost *:80>\n\
    DocumentRoot /var/www/html/public\n\
    <Directory /var/www/html/public>\n\
        AllowOverride All\n\
        Require all granted\n\
    </Directory>\n\
</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

# Habilitar mod_rewrite
RUN a2enmod rewrite

# Crear el proyecto si no existe
CMD bash -c " \
    if [ ! -f public/index.php ]; then \
      composer create-project codeigniter4/appstarter .; \
    fi && \
    chown -R www-data:www-data /var/www/html && \
    apache2-foreground"
