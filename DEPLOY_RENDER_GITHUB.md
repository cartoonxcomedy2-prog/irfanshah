# Deploy Guide (GitHub + Render)

## 1) Push project to GitHub
1. Create an empty GitHub repo: `cartoonxcomedy2-prog/irfanshah`.
2. Push this code:
   - `git init`
   - `git branch -M main`
   - `git remote add origin https://github.com/cartoonxcomedy2-prog/irfanshah.git`
   - `git add .`
   - `git commit -m "Deploy-ready setup for Render"`
   - `git push -u origin main`

## 2) Create database for production
Use any MySQL host:
- Render MySQL private service (recommended for stable use)
- Any external MySQL provider

Collect these values:
- `DB_HOST`
- `DB_PORT` (usually `3306`)
- `DB_NAME`
- `DB_USER`
- `DB_PASS`

For your current cPanel naming, use:
- `DB_NAME=azlantra_youth_affair`
- `DB_USER=azlantra_irfanuser` (or your actual created full user name)
- SQL import file for phpMyAdmin: `database_azlantra_youth_affair.sql`
- Ready env template: `render_env_azlantra.txt`

## 3) Create Render Web Service
1. Go to Render dashboard.
2. Click `New +` -> `Web Service`.
3. Connect GitHub repo: `cartoonxcomedy2-prog/irfanshah`.
4. Render will detect `Dockerfile`.
5. Set:
   - Branch: `main`
   - Region: nearest
   - Plan: `Free` (or paid if you want no sleep)

## 4) Add Environment Variables in Render
Add these in service settings:
- `DB_HOST` (your cPanel MySQL host)
- `DB_PORT=3306`
- `DB_NAME=azlantra_youth_affair`
- `DB_USER=azlantra_irfanuser` (or your actual full user)
- `DB_PASS` (same password you set for DB user in cPanel)
- `DEFAULT_ADMIN_PASSWORD` (set your own secure admin password)

Optional:
- `DB_CHARSET=utf8mb4`

## 5) Deploy
1. Click `Create Web Service`.
2. Wait for build + deploy.
3. Open service URL.

## 6) Admin Login
- Username: `admin`
- Password: value of `DEFAULT_ADMIN_PASSWORD`

## Notes
- Upload folders are created automatically by Docker.
- If you use free plan, service can sleep when idle.
