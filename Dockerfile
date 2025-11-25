# Menggunakan image PHP FPM base
FROM php:8.1-fpm-alpine

# Instal tools dan Nginx
RUN apk add --no-cache nginx

# Instal ekstensi PHP yang dibutuhkan (sesuaikan jika Anda butuh lebih)
# Jika Anda pakai MySQL: pdo_mysql
# Jika Anda pakai PostgreSQL: pdo_pgsql
RUN docker-php-ext-install pdo pdo_mysql

# Setel directory kerja
WORKDIR /var/www/html

# Salin semua kode dari lokal ke container
COPY . .

# Hapus default config Nginx
RUN rm /etc/nginx/conf.d/default.conf

# Salin config Nginx kustom kita yang sudah dibuat
COPY .docker/nginx.conf /etc/nginx/conf.d/default.conf

# Expose port (Nginx akan berjalan di port 80)
EXPOSE 80

# Jalankan PHP FPM dan Nginx
CMD php-fpm -D && nginx -g "daemon off;"