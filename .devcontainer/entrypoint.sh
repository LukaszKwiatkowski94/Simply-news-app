#!/bin/sh
set -eu

if [ ! -f /var/www/html/.env ] && [ -f /var/www/html/example.env ]; then
	install -o vscode -g vscode -m 600 /var/www/html/example.env /var/www/html/.env
fi

if [ -f /var/www/html/.env ]; then
	install -o root -g www-data -m 640 /var/www/html/.env /run/simply-news.env
	export APP_ENV_FILE=/run/simply-news.env
fi

install -d -o mysql -g mysql /var/run/mysqld /var/lib/mysql

if [ ! -d /var/lib/mysql/mysql ]; then
	mysqld --initialize-insecure --user=mysql --datadir=/var/lib/mysql
fi

exec /usr/bin/supervisord -n -c /var/www/html/.devcontainer/supervisord.conf