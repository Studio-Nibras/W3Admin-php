# W3Admin PHP

W3Admin is a PHP Native migration of the original React + Express administration
dashboard. It uses PDO, PHP sessions, native routing, MySQL, Tailwind CSS v4,
and vanilla JavaScript.

## Requirements

- PHP 8.4+
- MySQL 8
- Node.js and npm
- Tailwind CSS v4 CLI

## Setup

1. Copy `.env.example` to `.env`.
2. Configure a dedicated MySQL account with `SELECT`, `INSERT`, `UPDATE`, and
   `DELETE` access to the `w3schools` database.
3. Import `database/w3admin.sql` if the `admins` or `activity_logs` tables do not
   already exist. Do not recreate the W3Schools tables or reset existing data.
4. Install frontend dependencies:

       npm install

5. Build the stylesheet:

       npm run build

## Development server

From this directory:

    php -S 127.0.0.1:8000 -t public

Open `http://127.0.0.1:8000/`.

For Tailwind development with live rebuilding:

    npm run dev

## Initial administrator

If no row exists in `admins`, open `/setup` and create the initial
administrator. Setup is automatically blocked after one administrator exists.
No default password is shipped by the application.

## Database configuration

Create `.env` with values similar to:

    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_NAME=w3schools
    DB_USER=w3admin_app
    DB_PASSWORD=your_dedicated_password
    APP_ENV=local

The `.env` file is excluded from Git. Never place real credentials in source
files or the example file.

## Routes

- `/setup` - initial administrator setup
- `/login` - administrator login
- `/dashboard` - dashboard summary, chart, and recent orders
- `/products` - product search and CRUD
- `/categories` - category search and CRUD
- `/customers` - customer search and CRUD
- `/suppliers` - supplier search and CRUD
- `/activity-logs` - filtered activity history
- `/settings` - profile and password management
- `/logout` - secure session logout
- `/health` - database health response

POST forms use CSRF tokens. Update and delete operations use POST with a
`_method` field for native PHP routing.
