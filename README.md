# Random Win Laravel

A Laravel 12 application for registering a user, issuing a unique seven-day access link, and playing the "Imfeelinglucky" game from that link.

## Setup

Run all commands from the repository root.

1. Build the PHP image:

```bash
docker compose build app
```

2. Install Composer dependencies:

```bash
docker compose run --rm --no-deps app composer install
```

3. Create the environment file and application key:

```bash
docker compose run --rm --no-deps app cp .env.example .env
docker compose run --rm --no-deps app php artisan key:generate
```

4. Start MySQL:

```bash
docker compose up -d mysql
```

5. Run migrations:

```bash
docker compose run --rm app php artisan migrate
```

6. Start the application:

```bash
docker compose up -d app
```

7. Open the app:

```text
http://localhost:8000
```

MySQL is available to the application internally at `mysql:3306`. The host machine port defaults to `3307` and can be changed with `FORWARD_DB_PORT`.

## Tests

The test suite uses in-memory SQLite and does not require MySQL.

```bash
docker compose run --rm --no-deps app php artisan test
```

Run the formatter check:

```bash
docker compose run --rm --no-deps app ./vendor/bin/pint --test
```

## Application Flow

1. `GET /` shows the registration form with `Username` and `Phonenumber`.
2. `POST /register` creates the user and redirects to the generated access link.
3. `GET /a/{token}` shows page A while the token is active and not expired.
4. Access links expire after 7 days.
5. Regenerating a link deactivates the current link and creates a fresh seven-day link.
6. Deactivating a link immediately makes it unusable.

## API

All API routes are protected by access-link middleware. Invalid tokens return `404`; expired or deactivated tokens return `410`.

```text
POST /api/links/{token}/regenerate
POST /api/links/{token}/deactivate
POST /api/links/{token}/lucky
GET  /api/links/{token}/history
```

`POST /api/links/{token}/lucky` returns:

```json
{
  "data": {
    "id": 1,
    "random_number": 800,
    "result": "Win",
    "win_amount": 400,
    "created_at": "2026-05-12T00:00:00.000000Z"
  }
}
```
