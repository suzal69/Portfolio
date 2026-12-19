# Laravel Portfolio & QA Showcase

A full-stack portfolio web application built with Laravel 12 and PHP 8.2, featuring a public showcase, admin CRUD management, a CMS-backed content editor, bug-report case studies, and a responsive Tailwind CSS and Vite frontend.

---

## 🚀 Features

### Public Showcase
* **Homepage:** Dynamic welcome view (`welcome.blade.php`) loaded with active portfolio items.
* **Detail Views:** Dedicated route for viewing individual portfolio items (`/portfolio/{portfolioItem}`).

### Admin Control Panel
* **Portfolio CRUD:** Complete Create, Read, Update, and Delete operations for portfolio items (`admin/portfolio`).
* **Media Handling:** Secure image upload and deletion managed via Laravel's public storage disk.
* **CMS:** Site content, navigation links, portfolio ordering/publishing, bug reports, timeline entries, and contact inbox managed from `/admin`.
* **Authentication:** Protected admin routes utilizing Laravel's auth middleware and profile management.

---

## 🛠️ Tech Stack

* **Backend:** Laravel 12, PHP 8.2, Eloquent ORM, custom validation, and resource controllers.
* **Frontend:** Blade templates, Tailwind CSS, Vite build tooling, and Alpine.js.
* **Tooling:** Composer for PHP package management and npm for frontend assets.

---

## ⚙️ Installation & Setup

If you want to clone and run this project locally, follow these steps:

### Render deployment fix
If you deploy this app on Render, do not rely on the local SQLite file because Render's filesystem is temporary. Follow these steps:

1. Create a PostgreSQL database in Render.
2. In Render > Environment, set:
   - `DB_CONNECTION=pgsql`
   - `DB_HOST=<render-postgres-host>`
   - `DB_PORT=5432`
   - `DB_DATABASE=<database-name>`
   - `DB_USERNAME=<username>`
   - `DB_PASSWORD=<password>`
   - or set `DATABASE_URL` with the full PostgreSQL connection string.
3. Run migrations in the Render deploy command:
   - `php artisan migrate --force`
4. If you use image uploads, also run:
   - `php artisan storage:link`
5. Recommended production environment values:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `SESSION_SECURE_COOKIE=true` (cookies only over HTTPS)

This ensures content created through the website is stored in a persistent database and remains visible after deploys and restarts.

1. **Clone the repository:**
   ```bash
   git clone https://github.com/suzal69/Portfolio.git
   ```

---

## Google Analytics on the dashboard (optional)

The admin dashboard can show real GA4 numbers next to the built-in visit counter.
It talks to the GA4 Data API directly, so no extra composer package is needed.

1. In [Google Cloud Console](https://console.cloud.google.com), enable the **Google Analytics Data API**, create a **Service Account**, and download its JSON key.
2. In GA4: **Admin > Property Access Management** and add the service account `client_email` with the **Viewer** role.
3. Copy the numeric **Property ID** from GA4 **Admin > Property Settings**.
4. On Render, upload the JSON key as a **Secret File** and set:
   - `ANALYTICS_PROPERTY_ID=<numeric property id>`
   - `ANALYTICS_CREDENTIALS_JSON=/etc/secrets/<secret-file-name>`
5. Never commit the JSON key. Without these variables the dashboard simply shows the local counter.

### Alternative: OAuth with your own Google account

If GA4 refuses to add the service account as a user, authorize your own account instead:

1. Google Cloud Console > Credentials > **Create credentials > OAuth client ID**, type **Desktop app** (configure the consent screen first if prompted, with the `analytics.readonly` scope and yourself as a test user).
2. Open the [OAuth Playground](https://developers.google.com/oauthplayground), click the gear icon, enable **Use your own OAuth credentials**, and paste the client ID and secret.
3. Authorize the scope `https://www.googleapis.com/auth/analytics.readonly` with your Google account.
4. Exchange the authorization code for tokens and copy the **refresh token**.
5. On Render set `GA_CLIENT_ID`, `GA_CLIENT_SECRET`, `GA_REFRESH_TOKEN` and `ANALYTICS_PROPERTY_ID`.

### Search Console card

Add the `https://www.googleapis.com/auth/webmasters.readonly` scope when authorizing, then
the same refresh token also powers the Search Console card. The property defaults to
`https://portfolio-l89r.onrender.com/` and can be overridden with `SEARCH_CONSOLE_SITE_URL`.
