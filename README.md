# Notification Platform

Notification API for a sales system, built with PHP 8.4, Laravel, PostgreSQL 17 and Nginx, all running in Docker.

## Prerequisites

- Docker with the Docker Compose plugin (`docker compose`).

PHP, Composer and PostgreSQL are **not** required on the host: they run only inside the containers. To get the code you also need Git.

## First-time setup

Follow the steps in order. Artisan depends on the Composer autoloader, so it cannot run before the dependencies are installed.

### 1. Clone the repository

```bash
git clone <repository-url>
cd notification-platform
```

### 2. Create the environment file

```bash
cp .env.example .env
```

Edit `.env`:

- Set `HOST_UID` and `HOST_GID` to the output of `id -u` and `id -g`.
- Set `DB_PASSWORD` to a local password.
- If port `8080` is already in use, change `NGINX_HTTP_PORT` and update the port in `APP_URL` to match.

Do this before running the next steps. PostgreSQL reads the database name and credentials only when its volume is first created, which happens in step 4. Changing them in `.env` later does not update an existing database.

Never commit `.env`.

### 3. Build the PHP image

```bash
docker compose build app
```

### 4. Install the Laravel dependencies

```bash
docker compose run --rm app composer install
```

A fresh clone has no `vendor/` directory, so this step is required.

This command also starts the `db` service, because `app` depends on it. On an empty volume, PostgreSQL creates the main database, and an initialization script creates the test database (`DB_TEST_DATABASE`).

### 5. Generate the application key

```bash
docker compose run --rm app php artisan key:generate --show
```

Copy the output, including the `base64:` prefix, into `APP_KEY` in `.env`.

### 6. Start the environment

```bash
docker compose up -d
```

### 7. Run the database migrations

```bash
docker compose exec app php artisan migrate
```

Sessions and cache are stored in the database, so the application does not work until these tables exist.

If the command cannot connect to the database, PostgreSQL may still be starting. Check that `db` is `healthy` with `docker compose ps`, then run it again.

### 8. Verify the installation

```bash
docker compose ps
curl -i http://localhost:8080/
curl -i http://localhost:8080/up
```

The `nginx`, `app` and `db` services should be running, with `db` marked as `healthy`. Both requests should return HTTP 200. If you changed `NGINX_HTTP_PORT`, use that port instead of `8080`.

## Daily commands

| Operation                    | Command                                   |
| ---------------------------- | ----------------------------------------- |
| Start                        | `docker compose up -d`                    |
| Stop                         | `docker compose down`                     |
| Show services                | `docker compose ps`                       |
| Follow logs                  | `docker compose logs -f`                  |
| Run an Artisan command       | `docker compose exec app php artisan ...` |
| Run a Composer command       | `docker compose exec app composer ...`    |
| Run the tests                | `docker compose exec app php artisan test` |
| Run the migrations           | `docker compose exec app php artisan migrate` |

The `exec` commands require the environment to be running.

After editing `.env`, run `docker compose up -d` to recreate the affected containers (`docker compose restart` does not apply the new values). After changing `HOST_UID` or `HOST_GID`, run `docker compose up -d --build`.

## Resetting the database

`docker compose down` stops and removes the containers but **keeps** the PostgreSQL volume, so your data is preserved.

> [!WARNING]
> The `-v` option **permanently deletes all PostgreSQL data**, in both the development and test databases.

To delete the data and start from an empty database:

```bash
docker compose down -v
docker compose up -d
docker compose exec app php artisan migrate
```

The databases are created again with the values currently in `.env`. As in step 7, if the migration cannot connect, wait until `db` is `healthy` and run it again.
