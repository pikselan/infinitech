# infinitech — single-file MDX homepage

A minimal agency homepage for **infinitech**, an IT consultancy. The site uses **one PHP entry file**, `index.php`, and does **not** include login, a CMS, a database, or an admin dashboard.

## Structure

```text
.htaccess                 Apache public-file whitelist
index.php                 All PHP logic, HTML, CSS, JavaScript, and SVG icons
content/site.mdx          Brand, contact, SEO, and bilingual site descriptions
content/home.en.mdx       English homepage content
content/home.id.mdx       Indonesian homepage content
content/portfolio/*.mdx   Portfolio projects and bilingual descriptions
assets/images/            Static SVG illustrations and Open Graph artwork
robots.txt                Search-engine directives
sitemap.xml               Bilingual sitemap
```

`index.php` is the only PHP file. CSS and JavaScript are embedded in it, so there is no build step or front-end framework. Static images remain separate files for normal browser/cPanel delivery.

## Public file access

The root `.htaccess` uses Apache `mod_rewrite` to allow only the homepage, public image assets, `robots.txt`, and `sitemap.xml`. It returns `403 Forbidden` for `readme.md`, `README.md`, `progress.md`, `content/`, and every other path. MDX files remain readable by PHP on the server, but are not directly accessible in a browser.

The cPanel/Apache server must permit `.htaccess` overrides and have `mod_rewrite` enabled.

## Editing content

The MDX files use a simple, readable frontmatter format followed by Markdown:

```mdx
---
title_en: Project title
title_id: Judul proyek
image: /assets/images/portfolio-retail.svg
published: true
order: 1
---
## English
A short English description.

## Indonesia
Deskripsi singkat dalam bahasa Indonesia.
```

- Frontmatter uses `key: value` lines. Empty values are allowed for optional fields.
- `content/site.mdx` controls the brand, domain, contact details, social links, SEO metadata, and the English/Indonesian descriptions used in the footer.
- `content/home.en.mdx` and `content/home.id.mdx` control hero/banner text, section labels, CTAs, services, about principles, and the process steps.
- In homepage MDX files, `## Services` contains `### Service title` items, `## About` contains `- principle` list items, and `## Process` contains items such as `### 01 — Discover`.
- Each `content/portfolio/*.mdx` file controls one project. Use `## English` and `## Indonesia` for its descriptions. Set `published: false` to hide a project and change `order` to control its position. Featured projects appear first, followed by `order`.
- The parser intentionally supports a small Markdown subset; no JSX compilation or external package is required.

## Run locally

PHP 8.1 or newer is required. From the repository root:

```bash
php -S 0.0.0.0:8080
```

Open `http://localhost:8080/`. Language URLs are:

- `/?lang=en` — English (default)
- `/?lang=id` — Indonesian

The selected language is remembered in a cookie. The light/dark preference is stored in browser local storage; light remains the default. The header and footer use the **IF** logo mark. A floating scroll-to-top button appears after 500px and respects reduced-motion preferences.

## cPanel deployment

1. Upload `.htaccess`, `index.php`, `content/`, `assets/`, `robots.txt`, and `sitemap.xml` to the cPanel document root (usually `public_html/`). Include `.htaccess` as a dotfile.
2. Make sure PHP 8.1+ is selected for the domain and that PHP can read the `content/` directory.
3. Make sure Apache `mod_rewrite` and `.htaccess` overrides are enabled.
4. Open `https://infinitech.my.id/` and test both language links, the theme toggle, and scroll to top.
5. Keep `index.php` at the document root so cPanel opens it as the directory index.

No database import, admin account, Composer install, or CMS setup is needed.

## SEO and content notes

- The canonical URL and structured data use `https://infinitech.my.id` through `APP_URL` in `index.php`.
- Update `APP_URL`, `robots.txt`, and `sitemap.xml` if the production domain changes.
- The Open Graph image is `assets/images/og-image.png`; use JPG/PNG for the best social-platform compatibility.
- MDX files are intentionally readable as plain text. The `.htaccess` whitelist keeps them out of browser access; also protect the hosting account and file permissions.

See [progress.md](progress.md) for implementation and verification notes.
