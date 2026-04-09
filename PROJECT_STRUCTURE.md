# Project Structure

This file describes the major folders and files in the DMS Laravel project, along with the purpose of each area and the most important subdirectories.

## Root Layout

- `.editorconfig` — editor configuration rules.
- `.env` — local environment variables (not committed to source control).
- `.gitattributes` — Git attributes and line ending handling.
- `.gitignore` — files and folders excluded from Git.
- `artisan` — Laravel CLI bootstrap file.
- `composer.json` / `composer.lock` — PHP dependencies and package metadata.
- `package.json` / `package-lock.json` — JavaScript dependencies and package metadata.
- `phpunit.xml` — PHPUnit configuration.
- `postcss.config.js` — PostCSS build configuration.
- `tailwind.config.js` — Tailwind CSS configuration.
- `vite.config.js` — Vite build setup.
- `README.md` — default repository readme.
- `PROJECT_OVERVIEW.md` — high-level project architecture and behavior.
- `development-update-feb4.md` — recent changelog / sprint summary.
- `laravel-doc/` — custom documentation resources or assets related to the app (likely docs/content, not standard Laravel folder).
- `node_modules/` — local frontend dependency store.
- `public/` — webroot assets and entry point.
- `resources/` — view templates, frontend assets, and generated docs.
- `routes/` — route definitions.
- `storage/` — Laravel runtime storage for logs, cache, compiled views, and file uploads.
- `tests/` — automated test cases.
- `vendor/` — installed PHP packages.

## app/

The application core lives in `app/`.

- `Console/` — custom Artisan commands, including documentation sync and export commands.
- `Http/`
  - `Controllers/` — request handling controllers for admin, user, public, and documentation flows.
  - `Kernel.php` — HTTP middleware and route configuration.
  - `Middleware/` — custom middleware, including LaRecipe access control.
  - `Requests/` — form request validation rules.
- `Models/` — Eloquent models representing `User`, `Project`, `Documentation`, `TimeLog`, and other domain entities.
- `Modules/` — feature-specific modules or domain extensions.
- `Policies/` — authorization policies.
- `Providers/` — service providers and app bootstrapping logic.
- `Services/` — application services such as LaRecipe export, markdown conversion, and sidebar/navigation generation.
- `View/` — view components or custom Blade component classes.

## bootstrap/

- `app.php` — Laravel bootstrap and service container setup.
- `providers.php` — precompiled provider list.
- `cache/` — framework cached configuration and routes.

## config/

Contains application configuration files.

- `app.php` — core Laravel application config.
- `auth.php` — authentication guards and providers.
- `cache.php`, `database.php`, `filesystems.php`, etc. — standard Laravel configuration.
- `larecipe.php` — LaRecipe documentation package configuration, including docs path, route, middleware, versions, and UI settings.

## database/

Database persistence and factory definitions.

- `factories/` — model factories for generating test/sample data.
- `migrations/` — schema definitions for users, roles, projects, documentations, comments, time logs, and project-user pivot tables.
- `seeders/` — data seeders to populate the database.

## public/

The public webroot.

- `index.php` — Laravel front controller.
- `storage/` — publicly available storage symlink for uploaded files.
- `build/` — compiled frontend assets.
- `vendor/` — published third-party frontend assets.
- `hot` / `storage` / `robots.txt` — runtime and static files.

## resources/

Application views, CSS, JS, and generated documentation.

- `css/` — CSS entrypoints and styles.
- `js/` — frontend JavaScript entrypoints.
- `views/` — Blade view templates used by the app admin, dashboard, user pages, and custom LaRecipe overrides.
- `docs/` — generated LaRecipe markdown documentation files under versioned directories (e.g. `resources/docs/1.0`).

## routes/

Application route definitions.

- `web.php` — all web routes, including public dashboard routes, auth routes, user CRUD, admin CRUD, and LaRecipe docs access.
- `auth.php` — authentication helper routes for login, registration, and password reset.
- `console.php` — console command route bindings (if used).

## storage/

Laravel runtime storage. Common content includes:

- `app/` — application file storage.
- `framework/` — framework cache, sessions, and compiled views.
- `logs/` — application logs.

## tests/

Automated tests.

- `Feature/` — HTTP and application feature tests.
- `Unit/` — unit tests for individual classes and services.

## vendor/

Composer-managed PHP dependencies, including Laravel and LaRecipe.

---

## Folder Structure Summary

### Application and behavior

- `app/` contains the heart of the system: business models, web controllers, services, and custom middleware.
- `resources/` holds the UI layer and generated documentation output for LaRecipe.
- `routes/` defines how users, admins, and documentation pages are exposed.
- `config/` contains package and framework settings, with LaRecipe configured for `/docs` and auth middleware.

### Documentation and docs integration

- `resources/docs/` stores the LaRecipe-generated markdown docs.
- `app/Services/LaRecipeExportService.php` transforms documentation records into LaRecipe markdown.
- `app/Http/Middleware/LaRecipeUserDocsMiddleware.php` controls per-user LaRecipe exports.
- `config/larecipe.php` configures the LaRecipe docs route, versioning, and middleware chain.

### Custom functionality

- `app/Console/Commands/` includes CLI sync commands that rebuild documentation from database content.
- `app/Models/Documentation.php` hooks published docs into export behavior automatically.
- `database/migrations/` defines project, user, documentation, comment, and time log persistence.

---

## Notes for a New Developer or AI Agent

This is a Laravel application built around a typical MVC structure. The most important directories to inspect first are:

1. `routes/web.php` — route flows and guard middleware.
2. `app/Http/Controllers/` — controller logic for admin and user features.
3. `app/Models/` — domain models and relationships.
4. `app/Services/` — LaRecipe export and markdown conversion utilities.
5. `config/larecipe.php` — documentation package behavior.
6. `resources/docs/` — generated documentation files and navigation.

Together, these folders reveal how the app manages projects, documentation, user roles, and the embedded LaRecipe documentation experience.
