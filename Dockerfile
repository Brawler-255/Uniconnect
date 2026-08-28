FROM php:8.2-apache

# Install the mysqli extension the app uses for its database connection
RUN docker-php-ext-install mysqli

# Enable Apache's rewrite module (harmless if unused, handy if you add rewrites later)
RUN a2enmod rewrite

# Copy the app into Apache's web root
COPY . /var/www/html/

# Render injects a PORT env var and expects the container to listen on it.
# Apache normally listens on 80, so we rewrite its config at startup.
ENV PORT=10000
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf

EXPOSE 10000

CMD ["sh", "-c", "apache2-foreground"]
