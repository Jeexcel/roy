# Application Audit

## Baseline

- Existing framework: Laravel 12.8.1
- Runtime: PHP 8.5.5
- Composer: 2.11.3
- Node.js: 26.14.0
- npm: 11.21.3
- Existing database configuration: MySQL
- Test database: isolated SQLite `:memory:` is configured for this phase
 - Framework upgraded: Laravel 13.46.0
 - PHP remains: 8.5.5

## Direct Composer dependencies

| Package | Baseline | Upgrade action |
|---|---:|---|
| laravel/framework | 12.8.1 => 13.46.0 | Upgraded |
| php | ^8.1 | Raise to PHP ^8.5 for this upgrade |
| laravel/cashier | 15.6.3 => 16.12.0 | Upgraded for PHP 8.5 compatibility |
| laravel/socialite | 5.19.0 => 5.33.0 | Upgraded |
| laravel/telescope | 5.7.0 => 5.29.0 | Upgraded |
| laravel/tinker | 2.10.1 => 3.2.0 | Upgraded |
| spatie/laravel-medialibrary | 11.12.9 | Retained; EXIF runtime enabled |
| spatie/laravel-permission | 6.16.0 => 8.6.1 | Upgraded |
| maatwebsite/excel | 3.1.64 => 4.0.7 | Upgraded |
| google/analytics-data | 0.22.2 => 0.29.0 | Upgraded |
| google/apiclient | 2.18.3 => 2.20.2 | Upgraded |
| masoudi/laravel-visitors | 1.1 | Keep unless Composer proves incompatibility |
| spatie/image | 3.8.1 | Resolve through Composer and retain |
| laravel/breeze | 2.3.6 | Upgrade with Laravel-compatible major if required |

## Frontend baseline

- Tailwind CSS 3.1.0 and `@tailwindcss/vite` 4.0.0 are incompatible as a mixed stack.
- Alpine.js 3 is used and must remain; React and Vue are not present and will not be introduced.
- Laravel Vite plugin is used.
- Existing CSS entry uses Tailwind 3 directives.
- Laravel Mix remains absent from the frontend dependencies; Vite is the active build tool.
- Tailwind CSS 4.0.0 now processes CSS through `@tailwindcss/vite`.

## Existing behavior inventory

- Public homepage, company, services, team, blog, privacy, and terms routes
- Contact form and email test route
- Breeze authentication, profile, password, and email verification flows
- Authenticated dashboard
- Security settings
- Site preferences
- Team member CRUD and ordering
- Gallery image CRUD and ordering
- Article CRUD and blog rendering
- Notifications
- Spatie permissions
- Telescope
- Google Analytics integration
- Visitor tracking
- Media library uploads
- TinyMCE rich-text editing

## Regression blockers found

- `SitePreferencesServiceProvider` queried tables during application boot. It could fail before migrations/tests establish those tables.
- PHPUnit did not force an isolated SQLite database.
- PHP 8.5 emits deprecation notices for legacy PDO MySQL constant names in Laravel 12 and application database configuration.

# React/Inertia Architecture Audit

## Controller/view integration

- The application currently returns Blade views directly from controllers through `view(...)` and `compact(...)`.
- Public content includes the homepage gallery and latest articles, editable Services and Company pages, articles, team, and static policy pages.
- Admin content includes the dashboard, article CRUD, profile/password/email verification, security settings, site preferences, team and gallery CRUD, and notifications.
- The migration should replace `view(...)` calls route-by-route with `Inertia::render(...)`; existing Blade routes can remain until their React replacement is complete.

## Authentication and authorization

- Breeze authentication uses Laravel's `web` guard and database-backed session authentication.
- Login redirects to the intended URL or `/dashboard`.
- Logout invalidates the session and regenerates the CSRF token.
- Authentication middleware protects dashboard, article management, settings, notifications, preferences, and profile routes.
- Most administrative routes additionally use `verified`.
- Email verification uses signed, throttled routes.
- The `User` model uses Spatie's `HasRoles` trait, and the package is installed, but current route declarations do not consistently enforce named roles or permissions.
- Inertia must retain Laravel middleware and CSRF protection. React should not replace session authentication or issue a separate token system.
- Named permission checks should be migrated to Laravel gates/policies or explicit middleware only after inventorying intended roles.

## Shared data

- `SitePreferencesServiceProvider` and `PreferencesSettingsController` share site preference data with Blade views.
- The preferences provider also shares the first four team members.
- Inertia shared props should expose a compact, serialized global data shape for `auth.user`, site preferences, flash messages, errors, and, where appropriate, authorization capabilities.
- Public `galleryImages`, `articles`, `pages`, team members, and notification data can remain controller/route props instead of becoming global props.

## File uploads

- Article images are moved directly into `public/images`.
- Preferences, team, and gallery uploads are moved directly into `public/assets/images`.
- The article update flow deletes old public files before replacement.
- Existing relative database paths must remain valid during migration.
- React can submit `multipart/form-data` through Inertia; validation and file storage must remain in Laravel controllers.
- A future storage abstraction should preserve old URLs and avoid destructive file or database changes during rollout.

## Database and model preservation

- Preserve existing Eloquent models: `User`, `Article`, `Page`, `SitePreference`, `TeamMember`, `GalleryImage`, notification models, and visitor relationships.
- Preserve table names and existing column semantics unless a separate data migration is approved.
- Article slug, `main_picture`, user ownership, page title/content, team ordering, gallery ordering, and preference paths are external behavior and must remain stable.
- The existing database will not be migrated or modified until implementation approval and a separate migration plan.

## Existing frontend

- Tailwind CSS 4 is active through Vite.
- Alpine.js remains in many Blade screens, dropdowns, modals, sidebar behavior, and Breeze forms.
- TinyMCE is used for article and editable page content.
- For React migration, use the TinyMCE React integration or a controlled maintained editor wrapper with its current assets and server-side output rules.
- Vite is the active build system; Laravel Mix is not a required runtime dependency.

# React/Inertia Compatibility Assessment

## Compatible

- Laravel controllers can return typed Inertia props while retaining existing Eloquent queries.
- Breeze session authentication is compatible with Inertia if login/register/reset/verify pages become React pages or retain Blade shells during gradual migration.
- Laravel CSRF, session middleware, signed routes, throttling, validation bags, and redirects fit Inertia without an API.
- Spatie Permission can share capabilities through middleware props and enforce permissions with existing Laravel middleware, gates, or policies.
- Media Library and direct public files can coexist during migration; React handles only the request UI.
- Public React pages can be SSR-rendered for initial HTML and crawlers; route-level Blade fallback can remain until each public route is converted.

## Constraints

- React does not remove the need for SEO HTML or SSR for public content.
- Inertia navigation is not a substitute for clean server routes or canonical URLs.
- Protected admin pages should not disclose content that should remain private in props or SSR output.
- The existing provider currently performs database reads during application boot. Inertia shared-data access should use application/middleware context and guard missing tables during migrations or tests.
- Existing Blade components, Alpine directives, TinyMCE initialization, and inline scripts will not automatically work inside React components.

# BrandVM Reference Assessment

## Verified

- BrandVM publicly identifies itself as Webflow output (`data-wf-domain`, `data-wf-page`, `data-wf-site`, Webflow CDN CSS/JS, jQuery, and Webflow assets).
- GSAP is used or integrated in public page markup/custom behavior through `data-gsap` and GSAP-related strings.
- The reference demonstrates a custom visual system, high-contrast editorial typography, asymmetrical sections, portfolio/media presentation, sticky/navigation behavior, scroll-based reveals, and responsive breakpoints.
- Public metadata includes Organization and OfferCatalog structured data and strong canonical/Open Graph metadata.

## Not verifiable from public HTML

- Proprietary Webflow Designer internals, CMS fields, private components, custom-code repository structure, source maps, and exact third-party plans cannot be established reliably.
- It is not possible to prove which GSAP plugins or animation timelines were used solely from public HTML.
- React and Next.js references in text or comments are not proof that the published site uses those frameworks.
- No proprietary BrandVM assets or source code will be reproduced or downloaded for implementation.

## Reproduction strategy

Reproduce visual principles and interaction outcomes: hierarchy, whitespace, strong typography, editorial pacing, image-led cases, restrained motion, fast navigation, and responsive adaptation. Use original Laravel data and original assets.

# Required Package Dependencies

## Composer

- `inertiajs/inertia-laravel` for server-side Inertia rendering and request handling.
- Optional `tightenco/ziggy` for generated named-route access in React if route helpers are preferred over explicit application URLs.
- Retain `laravel/framework`, `laravel/breeze`, `spatie/laravel-medialibrary`, `spatie/laravel-permission`, and `spatie/image`.
- Retain TinyMCE package assets or add a maintained official React wrapper without changing server-side content format.

## npm

- `@inertiajs/react`
- `react`
- `react-dom`
- `typescript`
- `@types/react`
- `@types/react-dom`
- `@vitejs/plugin-react`
- `gsap`
- `framer-motion` only if component-level declarative motion is implemented
- Optional Inertia SSR runtime support and TinyMCE React wrapper
- Retain `tailwindcss`, `@tailwindcss/vite`, `@tailwindcss/forms`, `laravel-vite-plugin`, Alpine.js, and Axios for legacy Blade routes during migration

# Recommended Architecture

Use one Laravel 13 application for routing, sessions, authorization, validation, Eloquent, uploads, queues, mail, analytics, and SSR. Use Inertia as the browser transport and React/TypeScript for rendered pages. Do not add a separate Node.js API server or standalone React application.

Create a public route group and an admin route group in React, with shared design primitives and separate layouts. Public components should receive SEO-neutralized serialization and server-rendered metadata. Admin components should receive only authenticated user data and the minimum required CMS records.

# SEO and SSR Strategy

- Use one server-rendered Inertia entry and metadata per public route.
- Add canonical URLs, title, description, Open Graph, Twitter metadata, robots directives, and JSON-LD.
- Generate real HTML for homepage, Services, Company, team, blog listing, article detail, and policy routes.
- Keep stable route URLs and article slugs.
- Avoid client-only content for primary text and links.
- Add sitemap and redirect strategy as a later implementation item if URL changes are considered.
- Admin pages do not require public SSR and should not emit indexed metadata.

# Public and Admin Structure

Public pages:

- `resources/js/Pages/Public/Home.tsx`
- `resources/js/Pages/Public/Company.tsx`
- `resources/js/Pages/Public/Services.tsx`
- `resources/js/Pages/Public/Team.tsx`
- `resources/js/Pages/Public/Blogs.tsx`
- `resources/js/Pages/Public/Article.tsx`
- `resources/js/Pages/Public/Policy.tsx`

Admin pages:

- `resources/js/Pages/Admin/Dashboard.tsx`
- `resources/js/Pages/Admin/Articles/*`
- `resources/js/Pages/Admin/Profile/*`
- `resources/js/Pages/Admin/Preferences/*`
- `resources/js/Pages/Admin/Security/*`
- `resources/js/Pages/Admin/Notifications/*`

These paths are recommendations only. The migration will add them only after approval.

# Risks and Rollback

Risks:

- Losing Alpine behavior during a broad Blade replacement.
- SSR and client hydration mismatches from browser-only APIs or animation state.
- SEO regressions from client-only headings, missing canonical tags, or broken server rendering.
- Oversized Inertia props exposing private or unnecessary fields.
- Upload regressions if storage conventions or public URLs change.
- Permission drift where UI is updated without matching server authorization.
- Increased bundle size from GSAP and Framer Motion on public routes.
- Accessibility regressions in custom navigation and image interactions.
- Webflow visual fidelity can be reproduced conceptually but not pixel-for-pixel without BrandVM asset and source measurements.

Mitigations:

- Migrate one route at a time and leave untouched Blade routes operational.
- Preserve server-side middleware and validation for every Inertia action.
- Use route-level feature tests and visual regression baselines.
- Tree-shake animation imports and load animation code only where needed.
- Use reduced-motion behavior and semantic HTML.
- Serialize only approved prop fields and server-authorize every admin action.
- Keep the existing public file paths valid and make storage changes separately.

Rollback:

- Revert route/controller render changes and React entry configuration.
- Restore Blade route mappings because Blade templates remain in place.
- Do not remove, rename, or migrate existing database tables during redesign rollout.
- Roll back frontend assets independently through Vite/package-lock and Composer lock state.

# Phase 2A Integration Audit

## New files

- `app/Http/Middleware/HandleInertiaRequests.php`
- `resources/views/app.blade.php`
- `resources/js/app.tsx`
- `resources/js/ssr.tsx`
- `resources/js/Pages/IntegrationTest.tsx`
- `resources/js/Pages/Public/.gitkeep`
- `resources/js/Pages/Admin/.gitkeep`
- `resources/js/Layouts/Public/.gitkeep`
- `resources/js/Layouts/Admin/.gitkeep`
- `resources/js/Components/.gitkeep`
- `resources/js/Animations/.gitkeep`
- `resources/js/types/global.d.ts`
- `resources/js/types/index.d.ts`
- `tsconfig.json`
- `config/inertia.php`

## Modified files

- `composer.json`
- `composer.lock`
- `package.json`
- `package-lock.json`
- `vite.config.js`
- `bootstrap/app.php`
- `routes/web.php`
- `.env.example`
- `tests/Feature/ExampleTest.php`

## Integration decisions

- Inertia middleware is appended only to the web middleware group.
- The existing Blade root layouts remain separate and are not replaced.
- Public and admin React page directories are reserved for later route migrations.
- The shared props exclude models, upload paths, permissions, and CMS collections unless a specific route needs them.
- Laravel remains responsible for validation, redirects, uploads, authorization, and CSRF.
- Inertia navigation and React rendering are enabled only for routes that explicitly call `Inertia::render`.
- SSR is opt-in through `INERTIA_SSR_ENABLED` and remains disabled in `.env.example` by default until public routes are migrated.

## Known limitations

- `/__inertia-test` is only an integration probe and can be removed after approval.
- Existing Blade pages do not use React or the Inertia root template.
- Named route helpers in React have not been configured; route links can be supplied as props or Ziggy can be added during redesign implementation.
- SSR is built and runtime-health tested, but SEO metadata and public route SSR have not been implemented.
- TinyMCE remains Blade-oriented until the first React CMS migration.
- Alpine.js remains bundled for legacy Blade layouts.
- The temporary SSR process is stopped after validation; production deployment must run `php artisan inertia:start-ssr`.

# Phase 2B Design Foundation Audit

## Public design system

- Added a cream, ink, coral, lime, and blue token set.
- Added a fluid container, editorial section spacing, display/heading/copy hierarchy, image frames, border rules, hover states, and pill buttons.
- Added public header, desktop navigation, services mega menu, mobile navigation, and footer.
- Added reusable section heading, image, CTA, content-section, and public button/link components.
- The public preview uses original abstract SVG compositions rather than BrandVM assets.

## Admin design system

- Added a responsive admin layout with a fixed mobile sidebar, sticky desktop sidebar, top navigation, account link, and main content area.
- Added breadcrumbs and page headers.
- Added dashboard cards, tables, form fields, select controls, primary/secondary/danger buttons, modal, alerts, loading, and empty states.
- The admin preview is a reusable system demonstration, not a functional CMS management page.

## Animation architecture

- GSAP is the scoped owner for scroll-triggered section reveals and image reveals.
- Framer Motion handles focused menu, overlay, and content reveal interactions.
- GSAP plugin registration is guarded for browser use.
- GSAP contexts are reverted when React components unmount.
- Reduced-motion is detected before movement is created.
- The mobile menu and admin modal respond to Escape.

## New design foundation files

- `resources/css/app.css`
- `resources/js/Animations/gsap.ts`
- `resources/js/Animations/motion.ts`
- `resources/js/Animations/useGsapContext.ts`
- `resources/js/Components/AdminCard.tsx`
- `resources/js/Components/AdminControls.tsx`
- `resources/js/Components/AdminFeedback.tsx`
- `resources/js/Components/AdminPageHeader.tsx`
- `resources/js/Components/AdminTable.tsx`
- `resources/js/Components/CTASection.tsx`
- `resources/js/Components/ImageContainer.tsx`
- `resources/js/Components/MotionReveal.tsx`
- `resources/js/Components/PublicButton.tsx`
- `resources/js/Components/ReusableContentSection.tsx`
- `resources/js/Components/SectionHeading.tsx`
- `resources/js/Layouts/Public/PublicLayout.tsx`
- `resources/js/Layouts/Public/PublicHeader.tsx`
- `resources/js/Layouts/Public/PublicDesktopNav.tsx`
- `resources/js/Layouts/Public/PublicMobileNav.tsx`
- `resources/js/Layouts/Public/PublicFooter.tsx`
- `resources/js/Layouts/Admin/AdminLayout.tsx`
- `resources/js/Layouts/Admin/AdminSidebar.tsx`
- `resources/js/Layouts/Admin/AdminTopNav.tsx`
- `resources/js/Pages/DesignFoundation.tsx`

## Modified foundation files

- `routes/web.php`
- `tests/Feature/ExampleTest.php`
- PROJECT_REDESIGN documentation

## Foundation boundaries

- No migration, schema, model, controller, authentication, Blade view, or existing route behavior was changed.
- No individual public or admin management page was implemented.
- No proprietary BrandVM assets or source code were copied.

# Phase 2C Activation Audit

## Migrated controllers and views

- `HomeController::index` now returns `Inertia::render('Public/Home')`.
- `DashboardController::index` now returns `Inertia::render('Admin/Dashboard')`.
- The old `welcome.blade.php` and `dashboard.blade.php` are retained but are no longer rendered by these routes.

## React components used

- `resources/js/Pages/Public/Home.tsx`
- `resources/js/Pages/Admin/Dashboard.tsx`
- `Layouts/Public/*`
- `Layouts/Admin/*`
- Public and admin cards, headings, images, buttons, CTAs, tables, alerts, and feedback primitives.

## Shared and dynamic data

- Site title, logo, favicon, and CEO picture are serialized safely for Inertia.
- Homepage gallery, latest articles, team members, and articles preserve database-backed records.
- The dashboard retains total, unique, returning, and daily visitor values plus article visit counts.
- Flash success/error and authenticated user props remain available through Inertia middleware.

## Contact and uploads

- `/send-email` remains unchanged and is submitted with `useForm`.
- Validation, mail sending, guest notification creation, and flash responses remain in `ContactController`.
- Existing upload controllers and public upload paths are unchanged.

## Legacy dependency assessment

- The homepage and dashboard no longer depend on the old Blade public/admin layouts.
- Bootstrap CSS/JavaScript, Remix icons, AOS, Fancybox, Swiper, Font Awesome, jQuery, Chart.js, and old inline styles remain referenced by remaining Blade pages.
- Alpine.js remains required by existing Blade navigation and component behavior.
- Figtree remains in legacy guest/app layouts and is not loaded by the migrated React entry.
- Obsolete dependencies should be removed only after all remaining Blade pages are migrated and compatibility tests pass.

## Known issues

- `/company`, `/services`, `/team`, `/blogs`, and CMS management screens remain Blade.
- Browser screenshot capture was unavailable in the current tool environment.
- The dashboard chart is intentionally textual/card and table-oriented; no fake dashboard metric or chart source was added.
- No Pixel, React route helper, or separate API was introduced.

# Phase 3A Public Migration Audit

## Controllers migrated

- `PageController::company`
- `PageController::services`
- `ArticleController::allBlogs`
- `ArticleController::showblog`

## Route closures migrated

- `/team`
- `/landing`
- `/privacy-policy`
- `/terms-and-conditions`

## Blade views retained

- `resources/views/company.blade.php`
- `resources/views/services.blade.php`
- `resources/views/team.blade.php`
- `resources/views/articles/all_blogs.blade.php`
- `resources/views/articles/show.blade.php`
- `resources/views/landing.blade.php`
- `resources/views/privacy-policy.blade.php`
- `resources/views/terms-and-conditions.blade.php`

These views remain on disk for compatibility and rollback but are no longer returned by the migrated routes.

## React components added

- `resources/js/Pages/Public/ContentPage.tsx`
- `resources/js/Pages/Public/Team.tsx`
- `resources/js/Pages/Public/Blogs.tsx`
- `resources/js/Pages/Public/ArticleDetail.tsx`
- `resources/js/Pages/Public/Contact.tsx`
- `resources/js/Pages/Public/Policy.tsx`

## Preserved functionality

- Existing route URLs and names.
- Editable Company and Services database content.
- Team records and ordering.
- Article content, slugs, authors, and main images.
- Previous-article list.
- Contact validation, mail sending, guest notification, and flash responses.
- Site title, logo, favicon, and CEO preferences.
- Public navigation, footer, SEO metadata, SSR, and reduced-motion behavior.

## Known issues

- The dashboard screenshot route requires authentication and therefore captured the login page.
- No automated visual pixel comparison was used.
- Legacy public Blade views and CDN dependencies remain available for rollback and unmigrated route compatibility.
- Individual admin management workflows remain Blade and are the next migration scope.
