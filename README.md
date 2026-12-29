# Campus Journal

A responsive multi-user blog with categories, posts, comments and a versioned REST API. This project is a practical assignment for **TAU-SEN 305: Advanced Web Application Development**.

- **Student:** Adenikinju Oluwa Darasimi
- **Matriculation number:** 24/10MSS080
- **University:** Thomas Adewumi University
- **PHP:** 8.3.37 (development environment)
- **Laravel:** 13.x (installed 13.49.0; exact dependency versions are in `composer.lock`)
- **Database:** SQLite by default (Laravel Eloquent)
- **Frontend:** Blade, Bootstrap 5.3 and responsive custom CSS
- **API authentication:** `php-open-source-saver/jwt-auth` with a JWT bearer token

## Features

- Public paginated published-post feed with search and category filtering.
- Post detail pages with author, category, publication date and comments.
- Session-based web registration, login and logout; CSRF protection, validation and flash messages.
- Authenticated users can create, edit, publish or delete their own posts, and create/delete their own comments.
- Versioned public and JWT-protected REST endpoints, JSON API Resources, pagination and meaningful HTTP response codes.
- Authorization policies protect ownership; drafts and future posts are hidden from public pages and public API responses.

## Local setup

Prerequisites: PHP 8.3 or newer with Laravel's required extensions, Composer, Git and SQLite (PDO SQLite enabled). For Windows, Laragon can supply PHP. No Node build is required because Bootstrap is loaded through the CDN and custom CSS is served directly.

```sh
git clone https://github.com/OluwaDarasimi128/tau-sen305-holiday-24-10mss080.git
cd tau-sen305-holiday-24-10mss080
composer install
```

Copy `.env.example` to `.env` (Windows CMD: `copy .env.example .env`; Linux/macOS: `cp .env.example .env`), generate keys, create the database if needed and run migrations:

```sh
php artisan key:generate
php artisan jwt:secret
php -r "if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');"
php artisan migrate
php artisan db:seed
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). Use the sample accounts below or register a new account. Sample accounts and passwords are for **local development only**; never deploy a publicly accessible application with those defaults.

| Demo account | Email | Password |
| --- | --- | --- |
| Editor | editor@example.test | DemoEditor2027! |
| Reader | reader@example.test | DemoReader2027! |

The seeder is safe to run again and creates sample categories, posts, and a comment without duplicating them.

## Data model

- User **has many** posts and comments.
- Category **has many** posts.
- Post **belongs to** its author and category, and **has many** comments.
- Comment **belongs to** a post and its author.

Posts have unique slugs, draft/published status, and a publication timestamp. Foreign keys preserve relationships. Deleting a post also removes its comments.

## REST API

Base URL: `http://127.0.0.1:8000/api/v1`. Send `Accept: application/json` and `Content-Type: application/json` for JSON requests. Protected routes require the header `Authorization: Bearer <access_token>`.

| Method | Endpoint | Access |
| --- | --- | --- |
| GET | /categories | Public |
| GET | /posts?category=technology&search=Laravel&page=1 | Public |
| GET | /posts/{id} | Public |
| POST | /auth/register | Public |
| POST | /auth/login | Public |
| GET | /auth/me | JWT |
| POST | /auth/refresh | JWT |
| POST | /auth/logout | JWT |
| POST | /posts | JWT |
| PUT/PATCH | /posts/{id} | JWT, owner |
| DELETE | /posts/{id} | JWT, owner |
| POST | /posts/{id}/comments | JWT |
| DELETE | /comments/{id} | JWT, comment owner |

Register with `name`, `email`, `password`, and `password_confirmation`. Login with `email` and `password`, then use the returned `access_token` as a Bearer token. Refresh the token **before its expiry** (by default 60 minutes). Logout invalidates the current token.

Post create/PUT requires `title`, `body`, `category_id`, and `status` (`draft` or `published`); PATCH may supply only changed fields. To add a comment, send `body`.

Response codes include:

- **200** successful reads, updates, deletes, login, refresh and logout.
- **201** registration, post creation and comment creation.
- **401** missing/invalid JWT or invalid login credentials.
- **403** authenticated user does not own the affected resource.
- **404** resource not found or not publicly available.
- **422** invalid input.

### Postman collection and evidence

Import [docs/api_collection.json](docs/api_collection.json) into Postman. Start the Laravel server, use the default base URL, and run the requests in order. The collection captures tokens, category, post and comment IDs into local variables. Clear all tokens from collection variables and redact visible bearer tokens in screenshots before committing.

Screenshots of the running web application and actual API tests belong in [screenshots/](screenshots/). See [screenshots/README.md](screenshots/README.md) for suggested evidence.

## Testing

```sh
php artisan test
php artisan route:list --path=api/v1
```

Feature tests cover Eloquent relationships, seeding, public post visibility/search/pagination, web authentication, ownership, web comments, public API design, JWT registration/login/refresh/logout, protected API ownership, and validation.

## Security and structure

`.env`, `vendor/`, `node_modules/` and the local SQLite database are excluded from Git. Only `.env.example` is committed. Never expose JWT signing secrets or real passwords. The default web guard uses sessions; the separate API guard uses JWT, protected by `auth:api`.

- `app/Models`: data structures and relationships
- `app/Http/Controllers`: web/API request handling
- `app/Http/Requests`: validation and authorization
- `app/Http/Resources`: public JSON representation
- `app/Policies`: ownership authorization
- `app/Services`: shared post-writing logic
- `database/`: migrations, factories and seeders
- `resources/views/`: Blade UI
- `routes/`: web and REST routes
- `tests/Feature/`: automated integration tests
