# Use the official PHP image with Apache
FROM php:8.0-apache

# Install required PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy project files to the Apache root
COPY . /var/www/html/

# Set working directory
WORKDIR /var/www/html

# Set recommended permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Expose port 80
EXPOSE 80

# Use the default Apache start command
CMD ["apache2-foreground"]
