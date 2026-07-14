FROM alpine:latest

# Install relevant packages and initial setup
RUN apk update
RUN apk add --no-cache curl nginx php85 php85-common php85-ctype php85-curl php85-dom php85-fileinfo php85-fpm php85-gd php85-iconv php85-intl php85-mbstring php85-mysqli php85-openssl php85-pdo php85-pdo_sqlite php85-phar php85-session php85-tokenizer php85-xml php85-xmlreader php85-xmlwriter supervisor

# Copy files to image
COPY etc/ /etc/
COPY src/ /var/www/html/

# Make sure files/folders needed by the processes are accessable when they run under the nobody user
RUN chown -R nobody:nobody /var/www/html /run /var/lib/nginx /var/log

# Switch to use a non-root user from here on
USER nobody

# Expose the port nginx is reachable on
EXPOSE 8080

# Let supervisord start nginx & php-fpm
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]

# Configure a healthcheck to validate that everything is up&running
HEALTHCHECK --timeout=10s CMD curl --silent --fail http://127.0.0.1:8080/fpm-ping || exit 1