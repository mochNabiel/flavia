FROM php:8.2-apache

# Install ekstensi mysqli (karena kamu pakai MySQL)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copy semua file ke dalam container
COPY . /var/www/html/

# Set permission (opsional tapi aman)
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80