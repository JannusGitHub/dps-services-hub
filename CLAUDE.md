# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**DPS Services Hub** is a service catalog application with a PHP/MySQL backend and vanilla JavaScript frontend. It displays services, packages, products, brands, news/announcements, and allows filtering and search.

- **Backend**: PHP (procedural style) with MVC pattern, MySQL database
- **Frontend**: Vanilla JavaScript with Bootstrap 5, DataTables.net
- **Build**: Webpack for bundling JS and CSS assets
- **Admin Interface**: Hidden directory `a3b185f1-35fd-42d6-b476-028c3b779289/` containing controllers, models, views, and services

## Architecture

### Directory Structure

```
dps-service-hub/
├── a3b185f1-35fd-42d6-b476-028c3b779289/  # Admin interface (MVC)
│   ├── config/                             # Configuration (DB connection, env loading)
│   ├── controllers/                        # Business logic (PageController, CardController, etc.)
│   ├── models/                             # Database access layer (Card.php, Package.php, etc.)
│   ├── services/                           # Utility services
│   └── views/                              # Admin UI templates
├── database/                               # SQL schema files for each table
├── src/                                    # Frontend source
│   ├── script.js                           # Main JavaScript entry point
│   └── style.css                           # Main CSS entry point
├── dist/                                   # Webpack output (bundle.js, styles.css)
├── vendor/                                 # Composer dependencies (phpdotenv, uuid, PHPMailer)
├── index.php                               # Homepage (hero, news cards, services, explore more)
├── news-hub.php                            # News & Announcements archive (gallery + detail views)
├── news-hub.css                            # Page-specific styles for news-hub.php
├── services.php, package.php, etc.         # Other public page templates
├── header.php                              # Loads config, controllers, Bootstrap head
├── footer.php                              # Footer + JS scripts (jQuery, Bootstrap, script.js)
├── menu.php                                # Navigation bar template
├── style.css                               # Global stylesheet (hub design tokens + shared components)
└── webpack.config.js                       # Webpack build configuration
```

### MVC Pattern

- **Controllers** (`admin/controllers/`): Instantiate models and pass data to views. Expose getters like `getCardModel()`, `getSectionModel()`.
- **Models** (`admin/models/`): Database query layer using MySQLi prepared statements. Each model maps to a DB table.
- **Views**: PHP templates in `admin/views/` for the admin panel; public templates at root (index.php, news-hub.php, services.php, etc.)

### Database

- **Type**: MySQL (configured in `.env`)
- **Connection**: `config.php` loads env vars with phpdotenv, returns `$db` via `getDB()`
- **Schema files**: `/database/*.sql`
- **Key tables**: `cards`, `page_sections`, `packages`, `brands`, `products`, `service_group`, `users`
- **Pending migration**: `ALTER TABLE cards ADD COLUMN display_on_home tinyint(1) NOT NULL DEFAULT 0;` — required if not already run

### CSS Architecture

Two stylesheets are loaded globally (via `header.php`):
- **`style.css`** — global styles + shared hub card component (`hub-card-*` classes) + design tokens (`:root { --hub-* }`)
- **`news-hub.css`** — page-specific styles for `news-hub.php` and `index.php` (loaded via `<link>` tag in those pages)

Design tokens are defined once in `style.css` as CSS custom properties:
```css
--hub-blue, --hub-navy, --hub-blue-light, --hub-bg,
--hub-shadow-sm, --hub-shadow-md,
--hub-radius (16px), --hub-radius-sm (10px),
--hub-ease, --hub-title, --hub-muted, --hub-border
```

### Hub Card Component (`style.css`)

Shared card component used on both `index.php` and `news-hub.php`. Key classes:
- `.hub-card-link` — anchor wrapper (flex column, height 100%)
- `.hub-card` — white card with shadow, border-radius 16px, hover lift
- `.hub-card-img` / `.hub-card-img-placeholder` — 160px image area
- `.hub-card-body` — padded flex column content area
- `.hub-card-label` — blue pill label; `.hub-card-label.on-homepage` — green pill (shown when `display_on_home = 1`)
- `.hub-card-title`, `.hub-card-desc`, `.hub-card-meta`, `.hub-card-date`, `.hub-read-more`

### Frontend Build System

- **Entry**: `src/script.js` — bundles Bootstrap, DataTables, feather icons
- **Output**: `dist/bundle.js` / `dist/bundle.min.js`, `dist/styles.css` / `dist/styles.min.css`
- **Note**: `style.css` and `news-hub.css` at root are NOT part of the Webpack build — they are served directly

## Development Commands

### Build & Watch
```bash
npm run dev         # Development build (source maps, unminified)
npm run build       # Production build (minified, optimized)
```

### Database Setup
```bash
mysql -u root -h localhost dps-services < database/cards.sql
# Repeat for other schema files. Run migration if display_on_home column is missing:
# ALTER TABLE cards ADD COLUMN display_on_home tinyint(1) NOT NULL DEFAULT 0;
```

### Environment Setup
```
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=dps-services
```

## News & Announcements Feature

### news-hub.php — Public Archive Page

Standalone page with two view states toggled by `?id=` parameter:

**Gallery view** (`news-hub.php`):
- Shows all `active` + `inactive` cards from section_id = 19 (never `deleted`)
- Server-side search (`?search=`), timeframe filter (`?timeframe=month|quarter|year`), pagination (9 per page)
- Layout toggle: grid (3-col) ↔ list (1-col), persisted in `localStorage`
- "Filters" dropdown button (Bootstrap `data-bs-toggle="dropdown"`) with timeframe options
- Cards with `display_on_home = 1` show a green "Featured on Homepage" label; others show no label

**Detail view** (`news-hub.php?id={uuid}`):
- UUID validated via `/^[a-f0-9\-]{36}$/i` — invalid/deleted UUIDs redirect to `?not_found=1`
- Shows `active` and `inactive` cards (inactive = hidden from homepage but still deep-linkable)
- Renders `card_text` as rich HTML article body (Quill editor output)
- Breadcrumb trail: `News Hub / Card Title`
- Article end block with "Browse all news" button

**Deep-link format for email templates:**
```
https://services-hub.deltek.com/dps-service-hub/news-hub.php?id={card_uuid}
```

### Card Model Methods (`Card.php`)

New methods added for the news hub:

```php
getPaginatedCards($section_id, $limit, $offset, $search = '', $timeframe = '')
countCards($section_id, $search = '', $timeframe = '')
// private helper:
timeframeClause($timeframe)  // returns SQL clause for month/quarter/year
```

Both methods query `status IN ('active','inactive')` — not status = 'active' only.

### index.php News Section

- `getAllCard(19, '', true)` fetches only `display_on_home = 1` cards for the homepage preview
- News cards (`content_type = 'news'`) link to `news-hub.php?id={uuid}` instead of opening a modal
- Video cards still use the Bootstrap modal (`#videoModal`)
- Link cards navigate to `card_link` directly
- `news-hub.css` is loaded via `<link>` after `require('menu.php')`
- `script.js` returns early for `type === 'news'` in `initModals()` — no modal triggered

### Content Types (`content_type` column)

| Value | Homepage behavior | Archive behavior |
|-------|-------------------|-----------------|
| `news` | Links to `news-hub.php?id=uuid` | Detail view renders `card_text` |
| `video` | Opens video modal | (admin will migrate to `news` type) |
| `link` | Navigates to `card_link` | (admin will migrate to `news` type) |

## Key Development Patterns

### Adding a New Public Page

Follow the `news-hub.php` / `page.php` pattern:
```php
require('header.php');          // bootstraps $db and controllers
// ... fetch data ...
require('menu.php');            // renders navbar
?>
<link rel="stylesheet" href="page-name.css">  // page-specific CSS if needed
<!-- HTML here -->
<?php require('footer.php'); ?>
```

### Mega-Menu Conflict Warning

`style.css` contains global `.dropdown-menu` rules with `position: static !important` and `height: 430px !important` for the mega-menu navigation. Any Bootstrap dropdown on a public page **must** override these:
```css
.your-dropdown {
  position: absolute !important;
  height: auto !important;
}
```

### Database Queries

- Always use MySQLi **prepared statements**
- Dynamic WHERE clauses: build `$where`, `$params[]`, `$types` string, then `bind_param($types, ...$params)`
- Return `fetch_all(MYSQLI_ASSOC)` for lists, `fetch_assoc()` for single rows
- `status IN ('active','inactive')` for archive queries; `status = 'active'` for public-facing queries

### Conditional Home Display

Cards have a `display_on_home` column (tinyint). On `index.php`:
```php
$news = $n->getCardModel()->getAllCard(19, '', true); // true = display_on_home = 1 only
```
On `news-hub.php`, all active+inactive cards are shown regardless of `display_on_home`.

## File Upload System

The project uses **Plupload** (a JavaScript file upload library) for image uploads across both admin and public pages. The system is deployment-agnostic using a dynamic base path:

**Key Components:**
- **Uploaders** (3 instances):
  1. `uploader-logo.php` — handles image uploads for cover images (news, products, pages, services)
  2. `uploader-digest-banner.php` — handles banner images for monthly digests
- **Dynamic Path Loading**:
  - `footer.php` sets `window.APP_BASE_PATH` from PHP server-side path
  - `src/script.js` uses `APP_BASE_PATH` to construct correct relative paths to uploaders
  - Works seamlessly across all deployment locations (root level, subfolders, etc.)

**Button IDs triggering file selection:**
- `#pick-files` — triggers file browser for images (used in news, products, pages, services)
- `#pick-files-two` — second image slot (used in products)
- `#pick-banner-file` — banner image uploader (used in digest configuration)

**Upload Configuration in `src/script.js`:**
```javascript
var basePath = window.APP_BASE_PATH || '.';
var uploaderPath = basePath + (basePath.endsWith('/') ? '' : '/') + 'a3b185f1-35fd-42d6-b476-028c3b779289/uploader-logo.php';
```

## Important Notes

- The admin directory name is a UUID for obscurity — do not rename it
- `style.css` and `news-hub.css` are NOT built by Webpack — edit them directly
- Bootstrap CDN is loaded in `header.php`; Bootstrap Icons CDN is also loaded there
- `footer.php` loads jQuery, Bootstrap JS bundle, `dist/bundle.min.js` (bundled Plupload + Feather icons), and `script.js` — all deferred
- The `display_on_home` column must exist in the `cards` table — run the migration if missing
- **When suggesting URL-based solutions**: Always check CLAUDE.md for documented patterns first (e.g., file uploads, API paths). This prevents recommending hardcoded deployment-path solutions when a dynamic pattern already exists.
