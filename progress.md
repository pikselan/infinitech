# Progress — single-file MDX homepage

## Status

**Implementation complete — PHP parser, PHP-WASM rendering, MDX behavior, and Chromium browser checks passed. Actual cPanel deployment verification is still pending.**

## Context

- Branch: `arena/6162f0ba-infinitech`
- Base: `b98bf7ef5030ce6b6e262af8a556c66b10c7e947`
- Request: replace the previous multi-file CMS with one root `index.php`, remove login/CMS/database, and keep homepage content and portfolio editable as MDX.
- Public brand: **infinitech**
- Production domain: **infinitech.my.id**

## Completed

- [x] Created a root `index.php` as the only PHP file.
- [x] Removed the previous admin login, CMS pages, database schema, PDO repository, and Docker setup.
- [x] Embedded the homepage HTML, CSS, JavaScript, and SVG icon set in `index.php`.
- [x] Added a lightweight MDX frontmatter/Markdown reader with no external dependencies.
- [x] Added `content/site.mdx` for brand, contact, SEO, and bilingual site descriptions.
- [x] Added `content/home.en.mdx` and `content/home.id.mdx` for bilingual homepage content.
- [x] Added editable MDX portfolio files for retail, data, and security projects.
- [x] Preserved the responsive modern design, English/Indonesian switching, and light/dark theme.
- [x] Preserved published/featured portfolio filtering and ordering.
- [x] Kept static SVG/PNG images in `assets/images/` and SEO files at the repository root.
- [x] Removed the obsolete `/admin/` robots rule.
- [x] Updated `readme.md` and `README.md` with editing and cPanel instructions.

## Verification checklist

- [x] Parse `index.php` with `php-parser`.
- [x] Render the single-file homepage in English and Indonesian through PHP-WASM without PHP warnings.
- [x] Confirm the HTML doctype is the first output and the page contains the expected SEO/JSON-LD metadata.
- [x] Confirm services, about principles, process steps, and portfolio content are loaded from MDX.
- [x] Test MDX edits, new portfolio files, publish filtering, featured/order behavior, cookie language fallback, invalid language handling, and HTML escaping.
- [x] Check English and Indonesian desktop/mobile rendering in Chromium.
- [x] Test light/dark theme persistence, mobile navigation and Escape handling, image loading, labels, duplicate IDs, and horizontal overflow.
- [x] Browser console reported no errors; all checked images loaded.
- [x] Confirm `index.php` is the only PHP file in the repository and no legacy CMS/database code remains in the application.
- [ ] Test the final upload on cPanel; the sandbox does not provide the user's cPanel or a native PHP runtime.

## Verification notes

- PHP-WASM 8.2 rendered both language variants successfully; `php-parser` accepted the single PHP file.
- Chromium checked the rendered English and Indonesian pages at desktop and mobile widths. The theme remained dark after reload, the mobile menu opened/closed correctly, and no console errors or horizontal overflow were found.
- The browser preview uses generated static snapshots because native PHP is unavailable in this sandbox. It verifies the rendered page and JavaScript, not a native PHP/cPanel deployment.
- MDX uses readable frontmatter plus a small Markdown subset; it does not require JSX compilation.
- Static images are separate assets, while all PHP logic and front-end code are contained in `index.php`.
- There is no authenticated content editor. Protect cPanel/file access instead of expecting a CMS login.
- A real cPanel deployment test is still needed before production use, especially confirming that the document root uses the new root `index.php` and PHP 8.1+.
