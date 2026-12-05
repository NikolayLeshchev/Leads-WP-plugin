# Leads — WordPress lead capture plugin

Leads adds a lead capture form (a Gutenberg block) to a WordPress site, stores submissions in a custom database table through a REST API, and displays them on an admin page and in a "Latest leads" block.

Data flow:

```
Gutenberg block "Lead form"
        ↓ POST /wp-json/leads/v1/leads
REST controller
        ↓
Repository → {prefix}leads table
        ↓
Admin page "Leads" and "Latest leads" block
```

## Features

- "Lead form" block with configurable title and button text;
- public REST endpoint for creating a lead;
- protected REST endpoint for reading the latest leads;
- admin page with a lead list and deletion;
- "Latest leads" block with configurable count and status visibility;
- settings page that stores a notification email;
- object cache for the lead list and individual leads;
- cleanup of options and the database table on uninstall.

## Requirements

- WordPress 6.3 or newer;
- PHP 8.2 or newer;
- Composer 2;
- Node.js 20+ and npm (only for building the Gutenberg blocks).

## Installation

1. Copy the plugin to `wp-content/plugins/leads`.

2. When installing from source, install PHP dependencies from the plugin directory:

```bash
cd wp-content/plugins/leads
composer install
```

3. Build the blocks:

```bash
npm install
npm run build
```

The `vendor/`, `node_modules/`, and `build/` directories are not stored in Git, so both steps are required after cloning the repository.

4. Activate **Leads** under **Plugins** in WordPress.

5. Create a page and add the **Lead form** and **Latest leads** blocks.

6. The lead list is available under **Leads** in the admin menu; settings are under **Leads → Settings**.

## Architecture

```
leads/
├── leads.php                          — plugin entry point, autoloading, hooks
├── uninstall.php                      — removes options and the database table
├── src/
│   ├── Domain/
│   │   └── Lead.php                   — lead model and statuses, no WordPress dependency
│   ├── Repository/
│   │   ├── LeadRepositoryInterface.php
│   │   └── WpdbLeadRepository.php     — database access and caching
│   ├── Rest/
│   │   └── LeadsController.php        — REST: GET (admin), POST (public)
│   ├── Admin/
│   │   ├── LeadsPage.php              — lead list and nonce-protected deletion
│   │   └── SettingsPage.php           — plugin settings
│   ├── Installer.php                  — creates the table with dbDelta
│   └── Plugin.php                     — builds objects and registers hooks
├── blocks/
│   ├── leads-form/                    — lead form block
│   ├── latest-leads/                  — latest leads block
│   └── notice/                        — auxiliary notice block
├── tests/Unit/LeadTest.php            — unit tests for the domain model
├── composer.json
├── phpcs.xml
└── phpunit.xml
```

- `src/Domain/Lead.php` has no WordPress dependencies and is covered by unit tests.
- `LeadRepositoryInterface` decouples the controller and admin UI from the storage implementation. This is the dependency inversion principle (D in SOLID): the storage can be replaced in tests.
- `WpdbLeadRepository` encapsulates `$wpdb`, `prepare()`, and object cache access.
- `src/Plugin.php` is the composition root: it creates the repository, controller, and admin pages, then registers hooks.
- `src/Installer.php` creates the `{prefix}leads` table on activation with `dbDelta()` and stores the schema version in the `leads_db_version` option.

## REST API

Namespace: `leads/v1`. Route: `/leads`.

| Method | URL | Access | Purpose |
| --- | --- | --- | --- |
| `GET` | `/wp-json/leads/v1/leads` | `manage_options` | Return the latest leads |
| `POST` | `/wp-json/leads/v1/leads` | public | Create a lead |

`GET` parameters: `per_page` from 1 to 50, default 10.

`POST` parameters:

- `name` — required string, 2 to 30 characters;
- `email` — required, must be a valid email address.

### Create a lead: 201

```bash
curl -i -X POST https://example.com/wp-json/leads/v1/leads \
  -H "Content-Type: application/json" \
  -d '{"name":"Ivan","email":"ivan@example.com"}'
```

Response:

```http
HTTP/1.1 201 Created
Content-Type: application/json; charset=UTF-8

{"id":41}
```

`id` is the auto-incremented row ID in the leads table.

### Read without authorization: 401

```bash
curl -i https://example.com/wp-json/leads/v1/leads
```

Response:

```http
HTTP/1.1 401 Unauthorized
Content-Type: application/json; charset=UTF-8

{"code":"rest_forbidden","message":"Sorry, you are not allowed to do that.","data":{"status":401}}
```

Reading the list requires a user with the `manage_options` capability and an authenticated request (cookie plus `X-WP-Nonce`, or an application password).

## Security and caching

- SQL runs through `$wpdb->prepare()`; the table identifier is passed with `%i` and numbers with `%d`.
- Input is sanitized with `sanitize_text_field()`, `sanitize_email()`, `absint()`, and `wp_unslash()`.
- Output is escaped with `esc_html()`, `esc_attr()`, and `esc_url()`.
- Admin pages and the `GET` endpoint check `current_user_can( 'manage_options' )`.
- Lead deletion is protected by a nonce: `wp_nonce_field()` in the form and `check_admin_referer()` in the handler.
- The form sends an `X-WP-Nonce` header created with `wp_create_nonce( 'wp_rest' )`.
- Direct queries against the custom table are allowed in `phpcs.xml` because WordPress has no core API for this table.

Caching:

- object cache group: `leads`;
- latest leads list: key `latest_50`, TTL 1 hour;
- individual lead: key `lead_{id}`, TTL 1 hour;
- both keys are invalidated on save and delete, and `wp_cache_set_last_changed()` is called as well;
- with a Redis Object Cache drop-in the data is stored in Redis; otherwise WordPress uses a non-persistent per-request cache.

Transient counters are not used in the current version.

## Performance

The lead list is cached for an hour, so repeated renders of the "Latest leads" block do not query the database. Individual leads are cached by ID as well.

To measure the impact, use:

- **Query Monitor** — SQL query count and query time;
- **Lighthouse / PageSpeed Insights** — LCP, CLS, INP;
- the **Network** tab in DevTools — HTML, CSS, and JS size.

## Tests and coding standards

From the plugin directory:

```bash
composer test
composer lint
```

- `composer test` runs PHPUnit tests for the domain model;
- `composer lint` runs PHP_CodeSniffer with the WordPress coding standards;
- `composer fix` applies automatic fixes with PHPCBF where possible.

The CI workflow in `.github/workflows/ci.yml` runs `composer validate --strict`, `composer lint`, and `composer test` on PHP 8.2.