# Artisan Tech: instructions for Claude Code

University project (EAFIT, Software Architecture, prof. Daniel Correa), team 2. Laravel 13, PHP 8.5, MySQL, MVC.
The professor grades against strict course conventions ("la dictadura"), so **following the conventions matters more than being clever**.
The repo owner is Ismael (@IsmaelGC24). He reviews and approves everything.

## How to work
- Start in plan mode. List every file you will touch before editing anything.
- One change at a time. After each one: run the tests and Pint, show me the diff, and wait for my OK before committing.
- Make the smallest change that satisfies the request. No drive-by refactors, no new packages, no reformatting of files you did not need to touch.
- If a request conflicts with a convention below, say so. Do not silently pick one.

## Hard limits
- Never read, edit, print or commit `.env` or any file with credentials. `.env.example` is fine.
- No access to the server, GCP, the VM or the DuckDNS domain. Nothing is deployed from here.
- `php artisan migrate:fresh` only against the local database. Never edit an existing migration: every schema change goes in a **new** migration.
- Git: work on a branch. Never commit to `main`, never push, never force-push, never merge, never change `git config`. Commits go under Ismael's own identity.

## Commands
- Tests: `php artisan test` (SQLite in memory, no MySQL needed). Requires local PHP with dev dependencies (`composer install`, not `--no-dev`).
- Style: `./vendor/bin/pint --test` to check, `./vendor/bin/pint` to fix. In PowerShell: `vendor\bin\pint`.
- Run locally: `php artisan serve` (MySQL database `artisantech`; reset it with `php artisan migrate:fresh --seed`).
- The Docker image installs with `--no-dev`, so tests do not run inside the container.

## Architecture (`app/`)
- `Http/Controllers` (store), `Http/Controllers/Admin`, `Http/Controllers/Api`, `Http/Requests` (Form Requests), `Http/Middleware`
- `Models`: Eloquent models with typed getters and setters
- `Interfaces`: contracts for dependency inversion
- `Util`: service classes and interface implementations (`CardPayment`, `CashOnDeliveryPayment`, `MedellinWeather`, `AlliedStore`)
- `Providers`: service providers (`bootstrap/providers.php` lists the registered ones)
- Services: own JSON API `GET /api/products` (`Api\ProductApiController`); consumed APIs are Open-Meteo (`MedellinWeather`, shown on every store page through a view composer) and team 1's allied store (`AlliedStore`, page `/allied-products`).
- Dependency inversion: an interface in `app/Interfaces` whose name **ends in `Interface`**, implementations in `app/Util`, and a dedicated service provider in `app/Providers` that binds them. Controllers resolve the interface with `app(SomethingInterface::class)`.

## Conventions (summary of the wiki "Reglas de programación")
Routing and controllers:
- String-based routes (`'App\Http\Controllers\XController@method'`), always with `->name('...')`.
- No Route Model Binding: action parameters are `string $id` and the controller loads the model itself.
- Views receive data through a `$viewData` array and `->with('viewData', $viewData)`. Never `compact()`.
- Validation lives in Form Request classes, never inline `$request->validate()`.
- Helper and service classes are created with `new` (or called statically). Use `app()` only to resolve an interface, never `app(ConcreteClass::class)`.
- Our own JSON API builds its arrays with a `foreach`. No API Resources / `JsonResource`.

Models:
- A typed getter and setter for every attribute (`getName()`, `setName()`). No `setId`.
- A DocBlock at the top of the class listing its attributes and relations.
- Explicit `$fillable`, and it never includes `role`.

Views and i18n:
- Blade views extend a layout. Admin views and store views live in separate folders.
- No inline `style=""` and no `<?php` in Blade.
- All UI text goes through `__('file.key')`, with the key defined in both `lang/es` and `lang/en`.

Database and code style:
- Eloquent only: no raw SQL and no `DB::table`. `DB::transaction()` is fine.
- Seeders for demo data.
- Types on every parameter, return and property. English identifiers and comments. Pint must pass.

Git:
- Conventional Commits, e.g. `refactor(payments): ...`, `fix(allies): ...`, `docs: ...`.
- `main` is protected, so changes go through a pull request. Merge with "Create a merge commit" (no squash, no rebase).

## Docs
- The README is in Spanish. Keep it in sync with the code (class names, the architecture tree, the services tables).
- The wiki is a separate repo (`ArtisanTech.wiki`). Never edit it from here. If a change affects it, write the updated text in your reply so I can paste it.
- Exceptions already documented in the wiki (leave them as they are unless I ask): cart totals are computed in the controller (rule 7), one early migration was edited in place (rule 34), and the scaffolded `Auth` controllers do not follow every rule.