FROM php:8.6-apache-bookworm

RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    curl \
    gnupg \
    libonig-dev \
    supervisor \
    && install -d /usr/share/keyrings \
    && curl -fsSL https://repo.mysql.com/RPM-GPG-KEY-mysql-2025 | gpg --dearmor -o /usr/share/keyrings/mysql-archive-keyring.gpg \
    && . /etc/os-release \
    && echo "deb [arch=$(dpkg --print-architecture) signed-by=/usr/share/keyrings/mysql-archive-keyring.gpg] https://repo.mysql.com/apt/debian/ ${VERSION_CODENAME} mysql-8.0" > /etc/apt/sources.list.d/mysql.list \
    && apt-get update \
    && DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends mysql-community-server mysql-client \
    && docker-php-ext-install pdo_mysql mbstring \
    && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite

WORKDIR /var/www/html

RUN useradd --create-home --no-log-init --uid 1000 --shell /bin/bash vscode

COPY . /var/www/html
COPY .devcontainer/php.ini /usr/local/etc/php/conf.d/mysql-socket.ini
COPY .devcontainer/entrypoint.sh /usr/local/bin/simply-news-entrypoint.sh
RUN chmod +x /usr/local/bin/simply-news-entrypoint.sh \
    && chown -R www-data:www-data /var/www/html

RUN echo '<Directory /var/www/html>' > /etc/apache2/conf-available/app.conf && \
    echo '    Options Indexes FollowSymLinks' >> /etc/apache2/conf-available/app.conf && \
    echo '    AllowOverride All' >> /etc/apache2/conf-available/app.conf && \
    echo '    Require all granted' >> /etc/apache2/conf-available/app.conf && \
    echo '</Directory>' >> /etc/apache2/conf-available/app.conf && \
    a2enconf app

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/simply-news-entrypoint.sh"]