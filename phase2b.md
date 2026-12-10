# PHASE 2B – Complete React Design Foundation

The Laravel 13, Inertia.js, React 19, TypeScript, Tailwind CSS 4 and Vite integration is complete.

Read all project instructions and PROJECT_REDESIGN documentation before starting.

## Objective

Build the complete reusable design foundation for both the public website and administrative dashboard.

Reference: https://www.brandvm.com/

Do not implement the individual website pages yet.

## PART A – Public design system

Study the BrandVM reference carefully.

Establish:
- Typography hierarchy.
- Font selection.
- Color palette.
- Spacing system.
- Responsive breakpoints.
- Container widths.
- Grid system.
- Button styles.
- Image treatments.
- Section spacing.
- Border treatments.
- Hover states.
- Transitions.

Create reusable React components for:
- Public header.
- Desktop navigation.
- Mega menu.
- Mobile navigation.
- Footer.
- Buttons.
- Section headings.
- CTA sections.
- Image containers.
- Reusable content sections.

Use the reference's visual direction rather than generic agency templates.

## PART B – Admin design system

Create a separate administrative design system.

Implement:
- Responsive sidebar.
- Top navigation.
- Breadcrumbs.
- Page headers.
- Dashboard cards.
- Tables.
- Form controls.
- Buttons.
- Modals.
- Alerts.
- Notifications.
- Empty states.
- Loading states.
- Responsive content layouts.

The admin must be functional, clean and efficient.

## PART C – Animation foundation

Prepare reusable GSAP utilities for:
- Scroll-triggered animations.
- Section reveals.
- Hero sequences.
- Image reveals.
- Page-specific animation timelines.

Use Framer Motion only for focused component-level interactions.

Avoid duplicated animation responsibilities.

Ensure proper cleanup of GSAP contexts and ScrollTriggers when React components unmount.

Respect prefers-reduced-motion.

## PART D – Architecture

Maintain separate public and admin directories.

Use TypeScript throughout.

Keep shared UI components independent from page-specific components.

Do not introduce unnecessary dependencies.

## Restrictions

- Do not change database schemas.
- Do not rewrite controllers.
- Do not remove existing Blade pages.
- Do not change authentication.
- Do not implement individual public pages.
- Do not implement full admin management pages yet.

## Verification

Test:
- Public layout.
- Admin layout.
- Desktop navigation.
- Mobile navigation.
- Responsive sidebar.
- Keyboard accessibility.
- TypeScript.
- Client build.
- SSR build.
- Existing tests.

Update PROJECT_REDESIGN documentation and provide a detailed completion report.

Stop after the design foundation is complete.