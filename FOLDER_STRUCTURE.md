# FIT24 – Folder structure (php-hostinger)

Production deployable app lives entirely under **`php-hostinger/`**. Nothing in this tree is throwaway debug output—do not commit `curl_out.txt`, `diff.txt`, local PHP dumps, or similar (see `.gitignore`).

---

## Top-level layout

```
php-hostinger/
├── api/                    # JSON HTTP APIs (admin + public)
│   └── admin/              # login.php, logout.php (path-rewritten URLs)
├── config/                 # PHP config + DB (database.example.php = template)
├── css/                    # style.css, responsive.css, index.css, admin-dashboard.css
├── img/                    # Logos, hero, gallery, trainers, favicons, program art
├── includes/               # seo-head.php, assets.php (cache-busted URLs), visit_tracker.php
├── js/                     # main.js (front-end behaviour)
├── scripts/                # generate-favicons.mjs (npm run favicons); hash-password.php (admin password hash helper)
├── sql/                    # schema.sql
├── templates/              # PHP-rendered pages (included by *.php entry points)
├── video/                  # Hero background video (e.g. video.mp4)
├── .htaccess               # Apache rewrites + cache headers (Hostinger)
├── favicon.ico             # Site root icon (Chrome/Google default request); run npm run favicons
├── .gitignore
├── admin-login.php
├── admin.php
├── bmi-calculator.php
├── index.php
├── membership-form.php
├── robots.php              # Served as /robots.txt (rewrite)
├── router.php              # Local dev only: php -S localhost:8080 router.php
├── sitemap.php             # Served as /sitemap.xml (rewrite)
├── start-server.bat        # Windows: starts built-in server with router.php
├── package.json            # Dev-only: sharp for favicon generation
├── package-lock.json
├── FOLDER_STRUCTURE.md     # This file
└── README.md
```

---

## Entry points → templates

| PHP file | Typical URL | Template(s) |
|----------|-------------|---------------|
| `index.php` | `/` | `templates/index.php` |
| `bmi-calculator.php` | `/bmi-calculator.php` (or `/bmi-calculator` with rewrite/router) | `templates/bmi-calculator.php` |
| `membership-form.php` | `/join` (rewrite) | `templates/admin-register.php` |
| `admin-login.php` | `/admin-login` | `templates/admin-login.php` |
| `admin.php` | `/admin` | `templates/admin-dashboard.php` |

---

## `api/` (summary)

| Area | Role |
|------|------|
| Root PHP files | `gallery-images.php`, `save-lead.php`, `register-user.php`, `users.php`, `leads.php`, `analytics.php` |
| `api/admin/` | Session auth helpers for login/logout routes |

Exact rewrite paths are defined in **`.htaccess`** (production) and **`router.php`** (local).

---

## `includes/`

| File | Role |
|------|------|
| `seo-head.php` | Title, meta description, canonical, OG/Twitter, JSON-LD (when enabled) |
| `assets.php` | `asset_url()` / `h_asset()` — static URLs with `?v=filemtime` |
| `visit_tracker.php` | Persists visits for analytics API |

---

## `config/`

| File | Role |
|------|------|
| `config.php` | Sessions, timezone, `BASE_URL`, loads `assets.php` |
| `database.php` | Live DB credentials (**not** in repo if you adopt gitignore for secrets) |
| `database.example.php` | Copy to `database.php` on new environments |
| `auth.php` | Admin session checks |

---

## Front-end assets

- **`css/style.css`** — Main site theme (homepage + shared chrome).  
- **`css/responsive.css`** — Breakpoints.  
- **`css/index.css`** — BMI page + legacy/admin-register styling loaded alongside Bootstrap.  
- **`css/admin-dashboard.css`** — Admin UI.  
- **`js/main.js`** — Carousel, gallery, WhatsApp panel, navbar, etc.

Favicon regeneration: `npm install` then `npm run favicons` (uses `scripts/generate-favicons.mjs` and `img/logo.png`).

---

## Database

Import **`sql/schema.sql`** once per environment. Tables include `users`, `leads`, `page_visits` (and admin user seed per your schema file).

---

## Local vs Hostinger

| Concern | Local | Hostinger |
|--------|--------|-----------|
| Routing | `router.php` or URLs ending in `.php` | `.htaccess` clean URLs |
| Start | `start-server.bat` or `php -S localhost:8080 router.php` | Apache + PHP |

---

## Optional hygiene

- Keep **`config/database.php`** out of public repos if possible; use `database.example.php` + env-specific copies.  
- Do not upload **`node_modules/`** (already gitignored).  
- Large binaries (`video/*.mp4`) stay versioned only if you need them in CI/CD; otherwise document hosting them as static CDN assets.
