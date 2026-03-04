# Drupal Test Project Setup

This project runs Drupal 10 with MariaDB using Docker Compose.

## Prerequisites

- Docker Engine + Docker Compose plugin (`docker compose`)
- Port `8081` available on your machine (or set a different port with `DRUPAL_HTTP_PORT`)

## Quick Start

1. From the project root, start services:

   ```bash
   docker compose up -d
   ```

2. Open the site in your browser:

   - Default URL: `http://localhost:8081`
   - If you changed `DRUPAL_HTTP_PORT`, use that port instead.

3. (Optional) Follow logs while services start:

   ```bash
   docker compose logs -f web db
   ```

## Default Login Credentials

Use either of the following accounts:

- **Username:** `kochieng@intellisoftkenya.com`  
  **Password:** `Welcome@2026!&`

- **Username:** `limited@intellisoftkenya.com`  
  **Password:** `Welcome@2026!&`

## Database Details (for local/dev use)

These values are already configured in `docker-compose.yml`:

- Database: `drupal10test`
- Host: `db`
- Port: `3306`
- User: `drupal`
- Password: `sleekm`

The SQL dump at `data/drupal10test.sql` is mounted into MariaDB init and is imported on first DB container initialization.

## Common Commands

- Start containers:

  ```bash
  docker compose up -d
  ```

- Stop containers:

  ```bash
  docker compose down
  ```

- Stop containers and remove DB volume (full reset):

  ```bash
  docker compose down -v
  ```

- Rebuild and restart:

  ```bash
  docker compose up -d --build
  ```

## Notes

- The Drupal web root is configured to `web/`.
- If dependencies are missing, run:

  ```bash
  composer install
  ```
