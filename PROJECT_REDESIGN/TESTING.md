# Testing

## Baseline

The baseline test run used `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`. It exposed a boot-time provider query against `site_preferences` before migrations ran.

The configured MySQL database was not migrated or modified.

## Isolated test configuration

`phpunit.xml` now uses SQLite `:memory:` for test execution.

## Required verification

- `composer validate`
- `composer install`
- `composer check-platform-reqs`
- `php artisan about`
- `php artisan route:list`
- `php artisan test`
- `npm install`
- `npm run build`

## Final verification

- `composer validate --no-check-publish`: passed
- `composer install --no-interaction`: passed
- `composer check-platform-reqs`: passed
- `php artisan about`: Laravel 13.46.0 on PHP 8.5.5
- `php artisan route:list --except-vendor`: 51 routes registered
- `php artisan test`: 25 passed, 61 assertions
- `npm install`: passed
- `npm run build`: passed
- `npm audit --omit=dev`: no production vulnerabilities

# Phase 2A verification

## Automated checks

- `composer validate --no-check-publish`: passed
- `composer check-platform-reqs`: passed
- `php artisan about`: Laravel 13.46.0 on PHP 8.5.5
- `php artisan route:list --except-vendor`: 52 routes, including the isolated Inertia integration probe
- `npx tsc --noEmit`: passed
- `npm run build`: passed
- `npm run build:ssr`: passed
- `php artisan test`: 26 passed, 72 assertions

## Inertia probe

- Route: `/__inertia-test`
- Component: `IntegrationTest`
- Asserted props include `message` and shared `auth`.
- Existing Blade homepage test passed with `RefreshDatabase`.
- Authentication, verification, password, registration, and profile tests passed.

## SSR runtime

- SSR bundle: `bootstrap/ssr/ssr.js`
- SSR manifest: `bootstrap/ssr/ssr-manifest.json`
- Runtime: Node.js
- Port: 13714
- `php artisan inertia:start-ssr`: started successfully
- `php artisan inertia:check-ssr`: reported running
- Temporary SSR process was stopped after verification.

## Not tested

- Public route SSR metadata
- React browser navigation in an external browser
- Upload behavior in React forms
- Admin permission behavior in React
- BrandVM visual implementation

# Phase 2B verification

## Foundation checks

- `npx tsc --noEmit`: passed.
- `npm run build`: passed.
- `npm run build:ssr`: passed.
- `php artisan test`: 28 passed, 92 assertions.
- `npm audit --omit=dev --audit-level=high`: zero production vulnerabilities.
- SSR process started, passed health check, and was stopped.

## Foundation preview routes

- `/__design-foundation/public`: public layout, desktop navigation, mobile navigation, content grid, image treatment, and CTA primitives.
- `/__design-foundation/admin`: admin layout, responsive sidebar, top navigation, breadcrumbs, cards, table, form controls, modal, alerts, loading, and empty states.
- Both preview routes assert as Inertia `DesignFoundation` components with `mode` props.

## Accessibility and animation checks

- Public and admin components use semantic landmarks, labels, and focus-visible styles.
- Public mobile navigation and admin modal close with Escape.
- GSAP reveal and image timelines use scoped contexts and are skipped for `prefers-reduced-motion`.
- Framer Motion menu and content reveal patterns are paired with reduced-motion fallbacks.

## Not implemented in this phase

- Individual public pages
- Individual admin CRUD pages
- Database changes
- Controller changes
- Authentication changes
- Production route migration from Blade to React

# Phase 2C verification

## Migrated route checks

- `npx tsc --noEmit`: passed.
- `npm run build`: passed.
- `npm run build:ssr`: passed.
- `php artisan test`: 31 passed, 116 assertions.
- `npm audit --omit=dev --audit-level=high`: zero production vulnerabilities.
- SSR server started, passed health check, and was stopped.

## Real route tests

- `/` renders `Public/Home` with gallery, articles, team, preferences, and SEO props.
- `/dashboard` renders `Admin/Dashboard` with visitor data and article activity.
- `/send-email` accepts valid values, creates the guest notification, and flashes success.
- Auth, verification, password, registration, profile, and remaining Blade tests pass.

## SSR and compatibility

- SSR bundle includes `Public/Home` and `Admin/Dashboard`.
- The remaining Blade routes retain their existing Blade layouts and middleware.
- Legacy CDN Bootstrap, Figtree, Alpine, and Blade assets remain because unmigrated pages still use them.
- No database migration or existing upload workflow was executed.

## Screenshots

Desktop and mobile screenshot capture was not available in the current tool environment. Preview routes and build output were verified instead.

# React Fast Refresh verification

- Added `@viteReactRefresh` to the Inertia root template before `@inertiaHead` and `@vite`.
- Configured `@vitejs/plugin-react` with `fastRefresh: true`.
- Confirmed development HTML loads `/@react-refresh`, `/@vite/client`, and `resources/js/app.tsx` in that order.
- Confirmed `PublicDesktopNav.tsx` is emitted with `$RefreshReg$` and `$RefreshSig$` in development.
- Confirmed `npm run dev` starts Vite 6.2.6 on port 5173.
- Confirmed `npm run build` passes.
- Confirmed `npm run build:ssr` passes.
- Confirmed 31 tests pass with 116 assertions.

# Phase 3A verification

## Automated checks

- `npx tsc --noEmit`: passed.
- `npm run build`: passed.
- `npm run build:ssr`: passed.
- `php artisan test`: 34 passed, 196 assertions.
- `composer validate --no-check-publish`: passed.
- `npm audit --omit=dev --audit-level=high`: zero production vulnerabilities.

## Live public route checks

- `/`: 200
- `/company`: 200
- `/services`: 200
- `/team`: 200
- `/blogs`: 200
- `/articles/blog/daud-yahya-banking`: 200
- `/landing`: 200
- `/privacy-policy`: 200
- `/terms-and-conditions`: 200

## Screenshot coverage

Desktop screenshots were captured for:

- Homepage
- Company
- Services
- Team
- Blogs
- Article detail
- Contact
- Privacy
- Terms
- Dashboard login fallback

Mobile screenshots were captured for every migrated public route.

Screenshots are stored under [storage/screenshots](/C:/Project/roy/storage/screenshots).

## SSR

- All migrated React public page chunks are present in the SSR build.
- SSR server started and passed `php artisan inertia:check-ssr`.
- Temporary SSR process was stopped after verification.
