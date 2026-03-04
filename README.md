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

  ## Custom Module: Fun Time

  This project includes a custom Drupal module at `web/modules/fun_time`.

  ### What it does

  - Adds a public page at `/fun-time`.
  - Displays a configurable title and description.
  - Shows a login prompt message for anonymous users.
  - Applies a custom Twig filter to the description for administrator users.
  - Attaches JavaScript that changes the `<h1>` color every second.

  ### How it works

  1. **Routing** (`fun_time.routing.yml`)
    - `/fun-time` → `FunTimeController::home`
    - `/admin/config/fun-time/settings` → `FunTimeSettingsForm`

  2. **Controller** (`src/Controller/FunTimeController.php`)
    - Reads `fun_time.settings` config values (`title`, `admin_description`).
    - Returns a Twig render array using theme hook `fun_time_home`.
    - If user is anonymous, returns a login-required message instead.

  3. **Template** (`templates/fun-time-home.html.twig`)
    - Prints the configured `title`.
    - For logged-in users with the `administrator` role, prints `description|camelcase`.

  4. **Twig Extension** (`src/Twig/FunTimeTwigExtension.php`)
    - Registers a `camelcase` filter.
    - Converts text like `Admin Description` into `AdminDescription`.

  5. **JavaScript Behavior** (`js/fun_time.js`)
    - Drupal behavior finds `<h1>` and rotates its text color randomly.
    - Library is declared in `fun_time.libraries.yml` and attached by the controller.
    - It is also conditionally attached globally for users with role `limited` in `fun_time.module`.

  6. **Configuration Schema** (`fun_time.schema.yml`)
    - Defines typed config for:
      - `title`
      - `admin_description`

  ### Using the module

  - Enable from Drupal admin: **Extend** (`/admin/modules`) and enable **Fun Time**.
  - Configure values at `/admin/config/fun-time/settings`.
  - Visit `/fun-time` to see the output.
