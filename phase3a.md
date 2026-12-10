# PHASE 3A – Complete Public Website Migration

The following phases are complete:
- Phase 1: Project audit and preparation.
- Phase 2A: Laravel 13, Inertia, React, TypeScript and SSR integration.
- Phase 2B: Public and admin design foundations.
- Phase 2C: Actual homepage and admin dashboard activation.
- Phase 2C.1: Blank-page and React/Vite runtime issue resolved.

The actual homepage and dashboard now render using the new React/Inertia architecture.

The next objective is to migrate the remaining public-facing pages.

## 1. Start with an audit

Before implementation:

1. Read `.github/copilot-instructions.md`.
2. Read all relevant `PROJECT_REDESIGN` documentation.
3. Inspect Git status and the latest commit.
4. Review the current homepage and shared public layout.
5. Identify every remaining public-facing route and its current Blade view.
6. Identify its controller, database models, relationships, validation, forms and existing functionality.

Create a migration checklist in `PROJECT_REDESIGN/PROGRESS.md`.

Do not assume the original audit still describes the current code accurately.

## 2. Migrate all remaining public pages

Migrate the existing public-facing pages to React/Inertia.

Include all applicable pages discovered in the project, such as:

- About / Company
- Services
- Portfolio / Gallery
- Articles / Blog listing
- Individual article details
- Contact
- Any additional existing public pages

Use the existing route names and URLs wherever possible.

Do not create duplicate routes just to support the migration.

## 3. Design requirements

Use the established Phase 2B public design system and the visual direction approved for the project.

The pages should feel like one coherent website.

Requirements:
- Editorial typography and strong visual hierarchy.
- Generous but intentional whitespace.
- Carefully composed imagery.
- Consistent section widths and spacing.
- Refined responsive layouts.
- Consistent buttons, headings, navigation and footer.
- Appropriate hover and transition effects.
- GSAP for major animation sequences.
- Framer Motion for focused component interactions only.
- Respect reduced-motion preferences.

Avoid generic templates and unnecessary visual repetition.

Do not copy BrandVM's proprietary text, images or branding.

## 4. Preserve existing functionality

This is a frontend migration, not a backend rewrite.

Preserve:
- Existing database-backed content.
- Site preferences and branding.
- Team member data.
- Gallery images and ordering.
- Article content, authors, slugs and images.
- Existing contact form validation and submission.
- Email notifications.
- Existing URLs and SEO metadata.
- Existing authentication and permissions wherever applicable.

Do not invent statistics, testimonials, portfolio projects or business claims.

Use actual data supplied by Laravel.

## 5. Technical requirements

- React and TypeScript.
- Inertia.js.
- Existing Laravel 13 architecture.
- Existing SSR setup.
- Existing Tailwind CSS 4 design tokens.
- Reusable public components.
- Proper loading and error states.
- Accessible navigation and forms.
- Correct image handling.
- No unnecessary dependencies.

Avoid creating oversized page components. Extract reusable sections where appropriate.

## 6. Legacy Blade compatibility

Do not delete all Blade views or layouts.

Keep any views still used by authentication, admin workflows or unmigrated functionality.

Remove obsolete dependencies only after confirming that no remaining Blade page relies on them.

## 7. Verification

Verify every migrated page using its actual production route.

Test:
- Desktop and mobile layouts.
- Navigation and footer.
- All internal links.
- Forms and validation.
- Article listing and details.
- Gallery and image rendering.
- Dynamic content.
- SEO metadata.
- SSR and client hydration.
- Reduced-motion behavior.

Run:
- Strict TypeScript checks.
- Client production build.
- SSR production build.
- Existing automated test suite.
- Relevant new feature tests.

Capture screenshots of every migrated page at desktop and mobile widths.

## 8. Documentation and completion report

Update:
- `PROJECT_REDESIGN/PROGRESS.md`
- `PROJECT_REDESIGN/IMPLEMENTATION_PLAN.md`
- `PROJECT_REDESIGN/TESTING.md`
- `PROJECT_REDESIGN/DECISIONS.md`

Report:
- Every route migrated.
- Every route intentionally left in Blade.
- Components created or reused.
- Files changed.
- Existing functionality preserved.
- Tests and build results.
- Screenshots.
- Known issues.
- Exact next phase.

Do not begin migrating the admin settings and management workflows in this phase.

Stop when the public-facing pages are migrated and verified.