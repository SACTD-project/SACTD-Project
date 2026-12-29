# cPanel Git Version Control Deployment Guide

This repository uses **Option A (cPanel Git Version Control)** with tracked SQL database migrations so code and schema updates deploy safely to:

```
/home/dhanesha/sactd.dhaneshadistributors.site/
```

## How It Works

1. `.cpanel.yml` triggers `scripts/deploy.sh` when you click **Deploy HEAD Commit** in cPanel.
2. `scripts/deploy.sh`:
   - Copies application files into `/home/dhanesha/sactd.dhaneshadistributors.site/` without deleting live server files (`.env`, `.well-known/`, uploaded media in `uploads/`).
   - Keeps `Detabase/`, `scripts/`, `docs/`, `run_migration.php`, `.git/`, and `.cpanel.yml` out of the public webroot.
   - Automatically runs `scripts/migrate.php` if `/home/dhanesha/sactd.dhaneshadistributors.site/.env` exists.
3. `scripts/migrate.php`:
   - CLI-only (returns HTTP 403 if accessed via browser).
   - Tracks executed `.sql` files in the `schema_migrations` MySQL table so each migration runs only once.
   - Strips hardcoded `USE ...;` and `CREATE DATABASE ...;` statements so migrations always run against the database configured in `.env` (safe for cPanel prefixed database names).
4. `.htaccess` blocks directory listings and direct HTTP access to dotfiles, `error_log`, and sensitive folders while keeping `.well-known/` open for AutoSSL.

---

## First-Time cPanel Setup

### 1. Create the MySQL database & import initial schema
1. In cPanel → **MySQL Databases**, create a database and user, and assign all privileges.
2. In cPanel → **phpMyAdmin**, select the new database and import `Detabase/sactd_db.sql`.

### 2. Create the live `.env` file
In cPanel → **File Manager**, create `/home/dhanesha/sactd.dhaneshadistributors.site/.env` (enable **Show Hidden Files**):

```env
DB_HOST=localhost
DB_USER=dhanesha_your_db_user
DB_PASSWORD=your_strong_password
DB_NAME=dhanesha_your_db_name
```

> `.env` is in `.gitignore` and is never overwritten by deploys.

### 3. Connect GitHub in cPanel Git Version Control
1. Go to cPanel → **Git Version Control** → **Create**.
2. Fill in:
   - **Clone URL:** `https://github.com/SACTD-project/SACTD-Project.git`
   - **Repository Path:** `/home/dhanesha/repositories/SACTD-Project`
   - **Repository Name:** `SACTD-Project`
   - **Branch:** `main`
3. Click **Create**.

### 4. Baseline existing migrations (only if you imported a full dump that already contains them)
If your initial `sactd_db.sql` import already includes all tables and data from the existing files in `Detabase/migrations/`, run this once in cPanel Terminal / SSH so old migrations are marked as applied without re-running:

```bash
php /home/dhanesha/repositories/SACTD-Project/scripts/migrate.php \
  --env-file=/home/dhanesha/sactd.dhaneshadistributors.site/.env \
  --migrations-dir=/home/dhanesha/repositories/SACTD-Project/Detabase/migrations \
  --baseline
```

### 5. Deploy
In cPanel → **Git Version Control** → **Manage** → **Pull or Deploy**:
1. Click **Update from Remote**.
2. Click **Deploy HEAD Commit**.

---

## Ongoing Workflow (Code & Database Changes)

### Deploying code changes
1. Make changes locally and push to GitHub `main`:
   ```bash
   git add .
   git commit -m "Describe your change"
   git push origin main
   ```
2. In cPanel → **Git Version Control** → **Manage** → **Pull or Deploy**, click **Update from Remote** → **Deploy HEAD Commit**.

### Deploying database changes
1. **Never rely on re-importing `sactd_db.sql` on live** (it can overwrite production data).
2. Instead, add a new numbered/dated SQL file under `Detabase/migrations/`, e.g.:
   ```
   Detabase/migrations/20261230_add_example_column.sql
   ```
3. Commit and push to `main`.
4. Click **Update from Remote** → **Deploy HEAD Commit** in cPanel. Only the new SQL file(s) will execute automatically.

### Useful CLI checks
```bash
# Show applied vs pending migrations
php scripts/migrate.php --env-file=/home/dhanesha/sactd.dhaneshadistributors.site/.env --status

# Preview pending migrations without running them
php scripts/migrate.php --env-file=/home/dhanesha/sactd.dhaneshadistributors.site/.env --dry-run
```
