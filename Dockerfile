# Sử dụng image PHP có sẵn Apache
FROM php:8.1-apache

# Cài đặt các extension cần thiết cho MySQL (mysqli, pdo)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copy toàn bộ code từ thư mục hiện tại vào thư mục web của container
COPY . /var/www/html/

# Cấp quyền cho thư mục web
RUN chown -R www-data:www-data /var/www/html/

# Mở cổng 80
EXPOSE 80