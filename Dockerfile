FROM php:8.3-apache

# Extensions PHP nécessaires
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# Activer mod_rewrite pour les URLs propres
RUN a2enmod rewrite

# Configuration Apache
RUN echo '<Directory /var/www/html>\n\
    Options -Indexes\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' > /etc/apache2/conf-available/securecours.conf \
    && a2enconf securecours

# Copier le code source
COPY index.php /var/www/html/
COPY style.css /var/www/html/css/
COPY layout.php /var/www/includes/
COPY home.php xss-reflected.php xss-stored.php sqli.php csrf.php clickjacking.php path-traversal.php passwords.php owasp.php cryptography.php env-secrets.php about.php 404.php /var/www/pages/

# Permissions
RUN chown -R www-data:www-data /var/www/html /var/www/includes /var/www/pages \
    && chown -R www-data:www-data /tmp \
    && chmod 777 /tmp

# .htaccess pour le router
RUN echo 'RewriteEngine On\nRewriteCond %{REQUEST_FILENAME} !-f\nRewriteCond %{REQUEST_FILENAME} !-d\nRewriteRule ^(.*)$ /index.php [QSA,L]' \
    > /var/www/html/.htaccess

EXPOSE 80

# Message de démarrage
CMD ["apache2-foreground"]
