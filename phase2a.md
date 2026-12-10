# PHASE 2A – Install and Integrate React with Laravel 13

## Approved architecture

The user has approved the following architecture:

- Laravel 13.46.0
- PHP 8.5
- Inertia.js
- React
- TypeScript
- Tailwind CSS 4
- Vite
- GSAP for major animation sequences
- Framer Motion for focused component interactions
- SSR for public SEO-critical pages
- Separate public and admin React page structures
- Gradual Blade-to-React migration

Existing authentication, database, Eloquent models, permissions, uploads and backend functionality must be preserved.

## Objective

Integrate React, TypeScript and Inertia.js into the existing Laravel application.

This phase establishes the technical integration only. Do not start the visual redesign yet.

## Step 1 – Inspect

Inspect:
- composer.json
- package.json
- vite.config.js or vite.config.ts
- Existing Tailwind configuration
- Existing Laravel authentication
- Existing middleware
- Existing routes
- Existing Blade layouts
- Existing frontend entry points

Check whether any Inertia packages are already installed.

## Step 2 – Install dependencies

Use compatible versions of:
- inertiajs/inertia-laravel
- @inertiajs/react
- react
- react-dom
- TypeScript
- @types/react
- @types/react-dom
- Compatible Vite React plugin

Preserve Tailwind CSS 4 and the existing Vite setup.

Avoid unnecessary dependency changes.

## Step 3 – Configure Inertia

Implement:
- Inertia middleware.
- Inertia root Blade template.
- React application entry point.
- TypeScript configuration.
- Vite React integration.
- Page component resolution.
- Shared Laravel props.

Ensure existing Blade routes continue working.

Do not convert all existing routes to Inertia.

## Step 4 – SSR foundation

Establish the Inertia SSR entry point and compatible Vite SSR build.

Configure the SSR process without making it mandatory for existing Blade pages.

Document how public SEO-critical pages will use SSR.

## Step 5 – Architecture

Prepare separate directories for:
- Public React pages.
- Admin React pages.
- Public layouts.
- Admin layouts.
- Shared UI components.
- Animation utilities.
- TypeScript types.

Do not move or delete existing Blade files.

## Step 6 – Authentication and authorization

Preserve:
- Existing login and logout.
- Existing sessions.
- Existing authentication guards.
- Existing middleware.
- Existing role and permission checks.
- Existing CSRF protection.
- Existing file uploads.

Ensure Inertia responses respect existing access restrictions.

Do not recreate authentication in React.

## Step 7 – Test integration

Create a minimal test Inertia page and verify:
- Laravel renders it.
- React mounts correctly.
- Inertia navigation works.
- Shared props work.
- Authentication still works.
- Existing Blade pages still render.
- Vite production build succeeds.
- SSR build succeeds.
- Existing test suite passes.

Do not run destructive database migrations.

## Step 8 – Documentation

Update all PROJECT_REDESIGN documentation.

Record:
- Installed packages.
- Version numbers.
- Files created.
- Files modified.
- Integration decisions.
- SSR implementation.
- Known limitations.
- Test results.
- Next recommended task.

Stop after successful integration.

Do not begin the BrandVM visual redesign in this phase.