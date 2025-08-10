# Laravel LMS Frontend Templates

This folder contains Blade templates and route stubs for an LMS-style frontend.

## How to use

1. Create or open a Laravel project.
2. Copy the `resources/views` directory into your project (merge if it exists).
3. Merge `routes/web.php` with your project's `routes/web.php` (keep existing auth scaffolding if any).
4. Visit these routes:
   - `/` (welcome)
   - `/home`
   - `/about`
   - `/courses`
   - `/courses/{slug}`
   - `/cart`
   - `/checkout`
   - `/contact`
   - `/login`
   - `/register`

These templates use Bootstrap 5 via CDN, so no extra build step is required.