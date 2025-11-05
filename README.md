# Immo Gest — Apartment & Home Property Manager

Immo Gest is a lightweight Symfony application to manage real‑estate properties (apartments, houses, etc.). It focuses on simple, structured data entry: configure the property type, its surface, and even domain‑specific attributes like the number of walls per room or overall, so you can model the physical characteristics you care about.


## Key Features
- Create and manage properties (apartments/homes)
- Capture essential characteristics:
  - Property type (e.g., apartment, house)
  - Surface/area
  - Domain‑specific metrics (e.g., number of walls)
- Server‑rendered UI with Symfony Forms and Twig templates
- Doctrine ORM for persistence
- Ready for local development with Symfony CLI or Docker Compose


## Tech Stack
- PHP ≥ 8.4
- Symfony 7.1 (FrameworkBundle, Form, Validator, etc.)
- Doctrine ORM + Doctrine Migrations
- Twig (templates)
- Docker Compose (optional) for local infra

See `composer.json` for the authoritative list of dependencies.


## Getting Started

### 1) Clone the repository
```bash
git clone <your-repo-url> immo_gest
cd immo_gest
```

### 2) Install dependencies
```bash
composer install
```

### 3) Configure environment
Copy the base environment file and adjust as needed:
```bash
cp .env .env.local
```

Set your database connection in `.env.local`, for example:
```env
DATABASE_URL="postgresql://immo:immo@127.0.0.1:5432/immo_gest?serverVersion=16&charset=utf8"
# or MySQL/MariaDB, etc.
```

If you prefer to run services with Docker Compose, see the Docker section below and align `DATABASE_URL` to the container service.

### 4) Create database and run migrations
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate -n
```

### 5) Run the application
Using Symfony CLI (recommended):
```bash
symfony server:start -d
symfony open:local
```

Or PHP’s built‑in server:
```bash
php -S 127.0.0.1:8000 -t public
```

Open http://127.0.0.1:8000 in your browser.


## Docker (optional)
A `compose.yaml` is provided for local development. It typically includes a database service and any other needed infra.

Start services:
```bash
docker compose up -d
```

Stop services:
```bash
docker compose down
```

Make sure your `.env.local` `DATABASE_URL` points to the containerized database (e.g., host `db`, the user/password defined in `compose.yaml`).


## Usage
- Create a new property: navigate to `/property/new` and fill the form (type, surface, number of walls, etc.).
- Persisted data is managed via Doctrine and can be customized by extending the entities in `src/Entity`.

Directory highlights:
- `src/Entity/Apartment.php` — Example entity representing an apartment
- `src/Form/PropertyType.php` — Symfony Form to create/edit properties
- `src/Controller/PropertyController.php` — Controller actions and routing
- `templates/pages/property/new_property.html.twig` — Form template


## Customization
- Add new property attributes by editing the relevant entity in `src/Entity/` and updating the form in `src/Form/PropertyType.php`.
- Generate and run a new Doctrine migration to update the database schema:
  ```bash
  php bin/console make:migration
  php bin/console doctrine:migrations:migrate -n
  ```


## Quality & Testing
This project includes a `tests/` directory scaffold. If you plan to add automated tests, install PHPUnit and tooling of your choice:
```bash
composer require --dev phpunit/phpunit
```
Then run tests with:
```bash
./vendor/bin/phpunit
```


## Troubleshooting
- Clear cache (dev):
  ```bash
  php bin/console cache:clear
  ```
- Verify database connectivity matches `DATABASE_URL`.
- Ensure your PHP version is ≥ 8.4 as required by `composer.json`.


## Roadmap
- Property listings and search
- Editing/deleting properties
- Photo uploads and attachments
- Role‑based access control


## Changelog
See `CHANGELOG.md` for notable changes.


## License
This project is currently marked as proprietary (see `composer.json`). Adjust the license as needed for your distribution/use case.
