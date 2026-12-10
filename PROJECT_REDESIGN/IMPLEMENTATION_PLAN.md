# Implementation Plan

1. Document baseline behavior and dependency inventory.
2. Make test boot/database behavior isolated and add missing-table guards.
3. Upgrade PHP constraints and Composer dependencies to Laravel 13-compatible versions.
4. Reconcile the frontend on a consistent Tailwind CSS 4/Vite/Alpine stack.
5. Run platform, framework, route, test, and asset-build verification.
6. Add or improve focused regression tests without migrating the existing configured database.
7. Record outcomes and manual interventions in the redesign documents.

No frontend redesign or destructive migration is included in this phase.

## Completed

- Laravel 13.46.0 and compatible direct package lines were installed.
- PHP 8.5 platform requirements pass.
- Tailwind CSS 4 with `@tailwindcss/vite` replaced the mixed Tailwind 3/PostCSS setup.
- Production frontend assets build successfully.
- The test suite passes using isolated SQLite `:memory:`.

# React/Inertia Architecture Plan

## Stage 1 – Architecture foundation

1. Install and configure `inertiajs/inertia-laravel`, `@inertiajs/react`, React, React DOM, TypeScript, Vite React tooling, GSAP, and optional Framer Motion.
2. Add a single Inertia root Blade template and React entry point.
3. Add Laravel Inertia middleware for the existing session user, site preferences, team data, flash messages, validation errors, route metadata, and permission capabilities.
4. Configure Ziggy or equivalent named-route access for React, while keeping route names and Laravel URL contracts unchanged.
5. Keep existing Blade layouts available for unmigrated routes.

## Stage 2 – Public frontend migration

1. Preserve `/`, `/company`, `/services`, `/team`, `/blogs`, `/articles/blog/{slug}`, privacy, and terms routes.
2. Convert controllers route-by-route to `Inertia::render` with typed props.
3. Add public React layouts, SEO metadata, canonical links, Open Graph metadata, structured data, and server-rendered HTML.
4. Recreate navigation, spacing, typography, portfolio/gallery presentations, scroll reveals, image interactions, and responsive behavior as original design work.
5. Do not copy BrandVM assets or proprietary source code.

## Stage 3 – Admin frontend migration

1. Migrate dashboard, profile, security settings, preferences, team, gallery, notifications, and article CRUD screens only after public behavior is stable.
2. Add protected Inertia page layouts separate from public layouts.
3. Preserve `auth`, `verified`, and signed-route middleware.
4. Add explicit route or policy/permission gates where administration should be restricted. Existing Spatie Permission roles and permissions will remain authoritative.
5. Use regular Inertia form submissions or Axios only for purpose-specific requests; do not introduce a separate REST API.

## Stage 4 – Shared systems and verification

1. Preserve controller validation and Eloquent relationships.
2. Move public uploads to named Laravel storage services before changing disk layout, without changing existing database path values without a migration.
3. Preserve article slugs, notification models, page records, media paths, visitor tracking, and Google Analytics integration.
4. Add feature tests for every migrated route and browser-level tests for navigation, forms, uploads, permissions, and responsive behavior.
5. Verify SSR output, metadata, canonical routes, sitemap behavior, image attributes, keyboard operation, and reduced-motion behavior.

No frontend redesign or application code modification is part of the architecture-evaluation phase.

# Phase 2A – React/Inertia Integration Completed

## Installed

- Composer: `inertiajs/inertia-laravel` 3.8.0
- npm: `@inertiajs/react` 3.11.0
- npm: `react` 19.3.1 and `react-dom` 19.3.1
- npm: `typescript` 7.0.2
- npm: `@types/react` 19.3.3 and `@types/react-dom` 19.3.0
- npm: `@vitejs/plugin-react` 5.1.4
- npm: `gsap` 3.15.1
- npm: `framer-motion` 15.0.2
- Existing Vite 6.2.6 and Tailwind CSS 4.3.5 retained

## Configured

- Inertia web middleware added to the Laravel middleware stack.
- Shared props expose the authenticated user, site preferences, and flash messages.
- Root Inertia Blade template added.
- React and SSR entry points added.
- TypeScript configuration and typed React page directories added.
- Vite React plugin and SSR entry configuration added.
- `npm run build` builds client assets.
- `npm run build:ssr` builds the SSR bundle.
- `config/inertia.php` exposes SSR and page settings.
- `.env.example` includes SSR environment switches.

## Integration boundary

- Existing Blade routes and controllers are unchanged.
- The only active Inertia route is `/__inertia-test`; it is a temporary integration probe.
- Authentication middleware, CSRF, sessions, uploads, Eloquent models, and routes remain server-owned.
- No public or admin Blade page was converted in this phase.

# Phase 2B – Reusable Design Foundation

## Public foundation

- Defined cream, ink, coral, lime, and blue tokens.
- Defined responsive container, section, display, heading, copy, image, and button primitives.
- Added sticky public header with desktop navigation, services mega menu, mobile overlay navigation, and footer.
- Added `PublicButton`, `PublicLink`, `SectionHeading`, `ImageContainer`, `CTASection`, and `ReusableContentSection`.
- Added public foundation layout and responsive BrandVM-direction preview.

## Admin foundation

- Added separate admin layout, responsive sidebar, top navigation, breadcrumbs, page headers, cards, and table primitive.
- Added primary, secondary, and danger controls.
- Added form fields and select controls.
- Added modal, alert, notifications-ready feedback, empty, and loading states.
- Added admin foundation preview covering dashboard-style cards and CMS controls.

## Animation foundation

- Added GSAP plugin registration and page-context utilities.
- Added scroll reveal, image reveal, hero-ready utilities, reduced-motion detection, and context cleanup hooks.
- Added Framer Motion to public menu and focused component reveal patterns.
- No GSAP animation runs outside a scoped React context.

## Verification boundaries

- Public foundation, admin foundation, mobile navigation, desktop navigation, sidebar, modal, and reduced-motion behavior are represented in the React preview.
- Individual public pages and individual admin management pages are not implemented.

# Phase 2C – Real Homepage and Admin Dashboard Activation

## Migrated routes

- `/` now renders `Public/Home` through Inertia.
- `/dashboard` now renders `Admin/Dashboard` through Inertia.

## Preserved routes

- Company, Services, Team, blogs, article detail, auth, profile, preferences, security, notifications, article CRUD, and remaining Blade routes remain unchanged.
- Existing route names, middleware, sessions, CSRF, uploads, Eloquent models, and authorization boundaries remain server-owned.

## Homepage implementation

- Uses existing gallery, latest articles, team members, CEO image, and site preferences.
- Uses existing banking and community content without invented metrics or portfolio claims.
- Includes the existing contact form and Laravel POST behavior.
- Uses the public header, navigation, mobile navigation, footer, CTA, image, heading, and GSAP utilities.

## Admin implementation

- Uses the existing visitor data, Google Analytics flash behavior, and article visit counts.
- Uses the Phase 2B responsive admin shell and dashboard cards/table patterns.
- Does not add fake metrics or management operations.

## Remaining compatibility work

- Legacy Blade layouts and CDN/inline dependencies remain until the remaining routes are migrated.
- Individual Company, Services, Team, blogs, settings, uploads, and article management remain Blade React-migration candidates for later phases.

# Phase 3A – Complete Public Website Migration

## Migrated public routes

- `/` — `Public/Home`
- `/company` — `Public/ContentPage`
- `/services` — `Public/ContentPage`
- `/team` — `Public/Team`
- `/blogs` — `Public/Blogs`
- `/articles/blog/{slug}` — `Public/ArticleDetail`
- `/landing` — `Public/Contact`
- `/privacy-policy` — `Public/Policy`
- `/terms-and-conditions` — `Public/Policy`
- Homepage `/#gallery` — existing database-backed gallery

## Public React components added

- `Public/ContentPage`
- `Public/Team`
- `Public/Blogs`
- `Public/ArticleDetail`
- `Public/Contact`
- `Public/Policy`

## Intentionally retained Blade routes

- `/dashboard` and admin management workflows are out of Phase 3A scope.
- Login, registration, password, verification, profile, and authenticated Blade workflows remain Blade.
- Article CRUD routes remain Blade and are not public-facing.
- `/run-commands` and `/test-email` remain operational utilities.

## Next phase

Begin admin shell completion and management workflow migration without changing existing database schemas or authorization.
