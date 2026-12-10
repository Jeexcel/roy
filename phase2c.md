# PHASE 2C – Activate the New React/Inertia Design

Phase 2B is complete. The React/Inertia design foundation exists, but the actual application still renders its old Blade layouts. The website therefore looks unchanged.

Your task is to connect the new design foundation to the real application.

## First: Audit the current rendering architecture

Before changing anything:

1. Read `.github/copilot-instructions.md`.
2. Read all relevant files in `PROJECT_REDESIGN`.
3. Inspect the current Git status and latest checkpoint.
4. Identify the actual routes and controllers serving:
   - Public homepage
   - About/company page
   - Services page
   - Portfolio/gallery pages, if present
   - Contact page
   - Admin dashboard
   - Admin settings
5. Identify the existing Blade layouts and components used by these routes.
6. Inspect the Phase 2B public and admin preview routes and components.
7. Determine how Inertia middleware, SSR, shared props and authentication currently work.

Do not assume that the preview routes represent the real application.

## Part A – Migrate the public application shell

Connect the actual public website to the new React/Inertia public layout.

Requirements:
- Use the existing Phase 2B public design tokens and components.
- Replace the old public navigation with the new public header and navigation.
- Use the new mega menu and responsive mobile navigation.
- Use the new footer.
- Preserve dynamic site preferences, including site title, logo and favicon.
- Preserve existing public content and database-backed data.
- Preserve contact form functionality and validation.
- Preserve SEO metadata and SSR.
- Ensure existing URLs continue working.

Do not merely add React components alongside the old Blade layout. The actual public pages must render through Inertia.

## Part B – Migrate the homepage

Make the real homepage the first fully redesigned page.

Use the approved BrandVM-inspired visual direction:
- Large editorial typography.
- Strong visual hierarchy.
- Generous whitespace.
- High-quality imagery.
- Intentional image compositions.
- Refined section transitions.
- Distinctive calls to action.
- Responsive desktop and mobile layouts.
- GSAP for appropriate major scroll/hero animations.
- Framer Motion only for focused component interactions.

Use the existing database-backed content wherever appropriate. Do not invent business claims, statistics, testimonials or portfolio projects.

The homepage should look substantially different from the old homepage, not like a lightly restyled Blade page.

## Part C – Migrate the admin shell and dashboard

Connect the actual admin dashboard to the new React/Inertia admin layout.

Use the Phase 2B components:
- Responsive sidebar.
- Top navigation.
- Breadcrumbs.
- Page header.
- Dashboard cards.
- Tables and controls where appropriate.

Preserve:
- Existing authentication.
- Role and permission checks.
- Existing routes and route names where possible.
- Existing dashboard data and operations.
- Existing settings functionality.
- Existing upload and management workflows.

Do not create fake dashboard metrics or dummy operations.

## Part D – Legacy layout cleanup

Inspect the supplied legacy layouts and identify obsolete dependencies.

In particular, investigate:
- Tailwind CSS loaded from the old CDN.
- Bootstrap 4 CSS alongside Bootstrap 5 JavaScript.
- Duplicate or unnecessary global CSS/JS.
- Old Figtree font loading.
- Duplicate navigation and footer rendering.
- The footer placed outside the HTML body.

Remove obsolete dependencies only after confirming that migrated and remaining Blade pages do not rely on them.

Do not break legacy pages that have not yet migrated. Use a controlled compatibility strategy if necessary.

## Part E – Migration strategy

- Do not migrate every page in this phase.
- Do not delete all Blade layouts.
- Do not change database schema.
- Do not rewrite controllers unnecessarily.
- Do not change authentication or authorization.
- Do not remove existing features.
- Keep the remaining Blade pages functional until their migration phase.
- Use the existing Inertia architecture rather than creating another frontend system.

## Part F – Verification

Verify the actual application, not just preview routes.

Test:
1. Real public homepage renders the new React design.
2. Public navigation and mobile navigation work.
3. Dynamic site preferences are displayed correctly.
4. Contact form still works.
5. Actual admin dashboard renders the new React design.
6. Authentication and authorization remain intact.
7. Existing settings and uploads still work.
8. SSR renders the migrated pages.
9. Remaining Blade pages continue working.
10. Strict TypeScript, client build, SSR build and existing tests pass.

Capture screenshots of the actual homepage and admin dashboard, preferably desktop and mobile.

## Documentation

Update:
- PROJECT_REDESIGN/PROGRESS.md
- PROJECT_REDESIGN/IMPLEMENTATION_PLAN.md
- PROJECT_REDESIGN/TESTING.md
- PROJECT_REDESIGN/DECISIONS.md

Report:
- Actual routes migrated.
- Blade layouts replaced or retained.
- React components used.
- Files changed.
- Legacy dependencies removed or retained, with reasons.
- Features preserved.
- Tests and build results.
- Screenshots.
- Known issues.
- Exact next phase.

Stop after migrating the real homepage, public shell and admin dashboard. Do not proceed to all remaining internal pages.