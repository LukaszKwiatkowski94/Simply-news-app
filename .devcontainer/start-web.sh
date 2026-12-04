#!/bin/sh
set -eu

attempt=0
while [ "$attempt" -lt 60 ]; do
    if mysqladmin --protocol=socket --user=root ping --silent >/dev/null 2>&1; then
        break
    fi
    attempt=$((attempt + 1))
    sleep 1
done

if ! mysqladmin --protocol=socket --user=root ping --silent >/dev/null 2>&1; then
    echo "MySQL did not become ready within 60 seconds." >&2
    exit 1
fi

php /var/www/html/.devcontainer/bootstrap-mysql.php
php /var/www/html/database/init.php
exec apache2-foreground