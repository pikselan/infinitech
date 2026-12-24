# infinitech

A modern, bilingual agency homepage and native PHP content management system for **infinitech**, an IT consultancy. The public brand is intentionally kept short as **infinitech**; the production domain is **infinitech.my.id**.

## What is included

- Responsive modern homepage with an SVG hero banner and custom SVG icon/illustration system.
- English as the primary language and Indonesian as the second language.
- Light theme by default, with a persistent dark/light toggle.
- Services, selected portfolio, about, process, contact CTA, and footer sections.
- Native PHP application — no framework or front-end build step required.
- MariaDB storage through PDO MySQL.
- CMS login and dashboard for managing information, homepage content, portfolio, and media.
- SEO metadata, canonical/hreflang links, Open Graph/Twitter cards, JSON-LD, `robots.txt`, and `sitemap.xml`.
- Secure password hashing, PHP sessions, CSRF checks, and login throttling.

## Requirements

- PHP 8.1 or newer with `pdo_mysql`, `fileinfo`, and session support.
- MariaDB 10.6+ or MySQL 8+.
- A web server with the document root set to `public/`.
- Write permission for `public/uploads/` when using the media library.

## Quick start with Docker Compose

```bash
cp .env.example .env
docker compose up --build
```

Open `http://localhost:8080`. The Compose file starts MariaDB and Apache/PHP and uses the `infinitech` database automatically.

> Change the local development passwords in `.env` before using this setup outside your machine. For production, provide credentials through your server environment rather than committing them.

## Manual installation

### 1. Create the database

```sql
CREATE DATABASE infinitech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Import the schema:

```bash
mariadb -u root -p infinitech < database/schema.sql
```

### 2. Configure the application

Copy `.env.example` to `.env` and set:

```dotenv
APP_URL=https://infinitech.my.id
APP_TIMEZONE=Asia/Jakarta
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=infinitech
DB_USER=your_db_user
DB_PASSWORD=your_db_password
```

Real environment variables take precedence over `.env`. Do not commit `.env`.

### 3. Create an admin account

```bash
php bin/create-admin.php
```

The CLI asks for an email, name, and a password of at least 12 characters. It creates or updates the admin account without storing the password in the repository. For unattended provisioning, the same values can be supplied through `INFINITECH_ADMIN_EMAIL`, `INFINITECH_ADMIN_NAME`, and `INFINITECH_ADMIN_PASSWORD` environment variables.

### 4. Start the site

For local development with PHP's built-in server:

```bash
php -S 0.0.0.0:8080 -t public
```

Then open:

- Website: `http://localhost:8080/`
- Admin: `http://localhost:8080/admin/login.php`

For Apache/Nginx production, point the document root to `public/` and configure HTTPS. The application uses root-relative asset and admin URLs, so a subdirectory installation is not supported without adjusting those URLs.

## Using the CMS

Sign in at `/admin/login.php`.

| Area | What you can manage |
| --- | --- |
| Overview | Content counts and shortcuts to common tasks |
| Homepage | Hero/banner, services, about, process, and CTA copy in English and Indonesian |
| Portfolio | Create/edit/delete projects, draft/publish, featured order, tags, images, and project URLs |
| Media library | Upload JPG/PNG/WebP/GIF up to 5 MB, edit alt text, and delete assets |
| Settings & SEO | Brand name, domain, contact details, bilingual descriptions, metadata, keywords, and social image |

The first database connection automatically seeds the default settings and three editable starter portfolio entries. Replace the starter content with your real agency information before publishing.

### Language and theme

- `/?lang=en` displays the primary English homepage.
- `/?lang=id` displays the Indonesian homepage.
- The language choice is remembered in a cookie/session.
- The theme toggle stores `infinitech-theme` in local storage. With no saved choice, the site remains light.

### Images and SVG

The bundled illustrations and interface icons are SVG files in `public/assets/images/` and `includes/icons.php`. They stay sharp at any size and inherit theme colors where appropriate. For safety, arbitrary active SVG files are not accepted by the upload form; uploaded raster images are validated by MIME type and image inspection. Use the bundled SVG assets for custom artwork or add them as trusted code assets.

## SEO and deployment

Before going live:

1. Set `APP_URL=https://infinitech.my.id`.
2. Update the domain, contact email, location, and social URLs in **Settings & SEO**.
3. Replace the starter portfolio entries and homepage copy.
4. Upload a JPG or PNG Open Graph image. The bundled default is PNG; custom SVG images are not universally supported by social platforms.
5. Confirm `robots.txt` and `sitemap.xml` are reachable at `/robots.txt` and `/sitemap.xml`.
6. Enable HTTPS and keep the supplied upload-directory protection in place to block directory listing and executable-file access.

The JSON-LD block describes a `ProfessionalService`; keep its name, URL, email, and address in sync with the settings form.

## Project structure

```text
config/                 Application and database configuration
includes/               Bootstrap, helpers, SVG icons, content repository
database/schema.sql     MariaDB tables
templates/              Public homepage and partials
public/                 Web document root
public/assets/          Public CSS, JavaScript, and SVG images
public/admin/           CMS login, dashboard, and management pages
bin/create-admin.php    Secure CLI admin account provisioner
```

## Security notes

- Keep `.env`, database credentials, and admin passwords out of Git.
- Use HTTPS in production so session and language cookies can be secure.
- The upload directory is intentionally excluded from Git except for `.gitkeep` and `.htaccess`.
- Review uploaded files and remove unused media regularly.
- The application is a small native CMS; add your server's normal rate limiting, backups, and monitoring for a public deployment.

## Progress

See [progress.md](progress.md) for the implementation checklist and verification status.
