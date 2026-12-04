# Dev Container

The supported development environment is one VS Code Dev Container running PHP 8.6 with Apache and Oracle MySQL 8.0. Docker remains the runtime required by Dev Containers; the old multi-service Compose configuration has been removed.

## Start

1. Copy `example.env` to `.env` if it does not exist. Set a private value for `DB_PASS` and change `ADMIN_DEFAULT_PASSWORD`.
2. In VS Code, run **Dev Containers: Reopen in Container**.
3. Open http://localhost:8080.

MySQL starts before the schema initialization. The application uses a dedicated MySQL account with access to its database only. The named Docker volume `simply-news-mysql-data` preserves `/var/lib/mysql` across rebuilds and container recreation. MySQL is not published on a host port; connect from within the Dev Container using `localhost:3306`.

## Configuration

- PHP 8.6, Apache, `pdo_mysql`, and `mbstring`
- Oracle MySQL 8.0
- `DB_HOST=localhost`
- `DB_USER=simplynews` by default
- `APP_ENV=development`
- Application: http://localhost:8080

The default admin username is `admin`; the password is read from `ADMIN_DEFAULT_PASSWORD`. Change it before sharing the environment.

## Migrate Existing Compose Data

Before removing or pruning the old Compose volume, export its database. If the old MySQL container is still running:

```sh
docker exec simply-news-mysql sh -lc 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysqldump --single-transaction --databases "$MYSQL_DATABASE"' > simply-news-backup.sql
```

Keep the backup until the restored articles, categories, users, and comments are verified. After opening the project in the Dev Container, find its container ID with `docker ps`, then replace the initialized development database and import the dump:

```sh
docker exec <dev-container-id> supervisorctl -c /var/www/html/.devcontainer/supervisord.conf stop web
docker exec <dev-container-id> mysql --protocol=socket --user=root -e 'DROP DATABASE IF EXISTS simplyNewsDB'
docker exec <dev-container-id> php /var/www/html/.devcontainer/bootstrap-mysql.php
docker exec -i <dev-container-id> mysql --protocol=socket --user=root < simply-news-backup.sql
docker exec <dev-container-id> supervisorctl -c /var/www/html/.devcontainer/supervisord.conf start web
```

If `DB_NAME` differs from `simplyNewsDB`, use the configured database name in the `DROP DATABASE` command. The bootstrap uses the `.env` settings to recreate the application account before restoring.

## Backup and Restore

Create a logical backup from the running Dev Container:

```sh
docker exec <dev-container-id> mysqldump --protocol=socket --user=root --single-transaction --databases simplyNewsDB > simply-news-backup.sql
```

Restore with the migration commands above. Removing the named volume permanently deletes the local database; rebuilding the image does not require deleting the volume.
