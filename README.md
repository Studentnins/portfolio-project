# Nino Carl M. Larang — Personal Portfolio

A responsive personal portfolio built with Laravel, Inertia, Vue, and FormKit.
Visitors can view the profile, skills, and latest saved projects. The portfolio
owner can sign in and manage projects from the dashboard.

## Requirements

- PHP 8.3 or newer
- Composer
- Node.js 20 or newer
- npm
- SQLite (the default database)

## Setup

1. Install PHP and Node dependencies:

    ```bash
    composer install
    npm install
    ```

2. Create the environment file and application key:

    ```bash
    copy .env.example .env
    php artisan key:generate
    ```

3. Create the SQLite database:

    ```bash
    New-Item database/database.sqlite -ItemType File
    ```

    On macOS/Linux, use `touch database/database.sqlite`.

4. Configure the demo owner account in `.env`:

    ```env
    PORTFOLIO_OWNER_EMAIL=owner@example.com
    PORTFOLIO_OWNER_PASSWORD=password
    ```

    Use a unique password for a deployed application.

5. Run migrations and seed the owner account:

    ```bash
    php artisan migrate --seed
    ```

6. Build the frontend and start the application:

    ```bash
    npm run build
    php artisan serve
    ```

    For development with hot reloading, run `composer run dev` in a second
    terminal.

Open `http://localhost:8000`. Sign in with the owner email and password from
your `.env` file.

## Database

The project uses SQLite by default. The `projects` table stores `title`,
`description`, `category`, `project_url`, and timestamps. The starter kit's
`users` table remains in use for authentication.

For MySQL or PostgreSQL, update `DB_CONNECTION` and the related database values
in `.env`, create the database, then run `php artisan migrate --seed`.

## Owner Access

The `PORTFOLIO_OWNER_EMAIL` value identifies the only account allowed to open
the project-management page and project mutation endpoints. A signed-out
visitor is redirected to login, while a signed-in non-owner receives a 403
response.

The dashboard uses a temporary signed URL for the Manage Projects page. Typing
the plain `/manage-projects` address into another tab logs out the session and
redirects to the login page.

## Browser Checks

- Public portfolio displays profile, skills, and latest saved projects.
- Owner can add, edit, and delete projects.
- Refreshing the public portfolio shows each saved change.
- An empty title shows a validation message and creates no record.
- Signed-out visitors are redirected to login.
- Signed-in non-owner accounts are denied management access.
- Public portfolio and dashboard are usable at phone and desktop widths.

## Screenshots

![Public portfolio](docs/screenshots/public-portfolio.png)

![Manage Projects dashboard](docs/screenshots/manage-projects.png)
