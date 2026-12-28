# Production Deployment

The app needs PHP 8+, MySQL or MariaDB, and HTTPS. GitHub Pages cannot run it. Railway, a managed PHP host, or a VPS can host it.

## Database

1. Create a new database and a dedicated application user. Do not use MySQL `root` for the web app.
2. Grant that database user access only to the app database.
3. Import `database.sql` into the new database. It creates the schema and does not load demo users or sample financial records.
4. Do not import `seed.sql`.

## Production Environment

Set these values in your hosting provider's secret environment settings. Keep `.env` out of Git and the public web root.

```text
APP_ENV=production
APP_BASE_URL=
APP_SECURITY_KEY=<at least 64 random characters>
DB_HOST=<database host>
DB_PORT=3306
DB_NAME=<database name>
DB_USER=<dedicated database user>
DB_PASS=<database password>
DB_SSL_CA=<database CA certificate in PEM format>
DB_SSL_VERIFY_SERVER_CERT=0
ADMIN_INITIAL_PASSWORD=<unique temporary password, at least 16 characters>
OPENAI_MODEL=gpt-6.3-astra
OPENAI_API_KEY=<server-side OpenAI API key, optional>
```

Use an empty `APP_BASE_URL` at the domain root. For a subfolder deployment, use the subfolder path such as `/atm-audit-liquidation-system`.

`APP_SECURITY_KEY` should be generated with a password manager or a cryptographically secure random generator. Store it as a secret. On the first database connection, the app creates the `ADMIN` user from `ADMIN_INITIAL_PASSWORD` and requires a password change at first login. Delete `ADMIN_INITIAL_PASSWORD` from the hosting environment after that account exists. Do not use the local demo accounts in production.

Remote production MySQL connections require a TLS CA certificate in `DB_SSL_CA`. Grant the application user `REQUIRE SSL` as well. Set `DB_SSL_VERIFY_SERVER_CERT=1` only when the server certificate names the host in `DB_HOST`; Railway's stock MySQL certificate uses a generic name, so its TCP proxy requires this value to remain `0` unless you install a proxy-matching certificate.

If `OPENAI_API_KEY` is not set, the assistant remains unavailable. When enabled, a signed-in user can send a question and aggregate account balances and ledger totals for their access scope. Account names, notes, and individual entries are not sent. Use a key with an appropriate spending limit in the OpenAI project.

## Deploy

1. Upload or connect the repository. Exclude `.git/`, `.runtime/`, `.env`, and local exports.
2. Configure the production environment variables above.
3. Open the HTTPS site and sign in as `ADMIN` with the temporary password from your secret store.
4. Change that password immediately. Create staff accounts from Settings and assign each user to an ATM account.
5. Remove the temporary admin password from the hosting provider's environment settings.

The repository includes `.htaccess` rules that deny web access to environment files, SQL files, repository metadata, and dependency sources on Apache hosts that allow overrides. Keep those rules enabled. Vercel routes also block source and SQL artifacts.

## Railway

The repository includes a Dockerfile and `railway.toml`. Add a MySQL service, set the web service variables from its connection values, set `APP_ENV=production`, and add `APP_SECURITY_KEY` and `ADMIN_INITIAL_PASSWORD`. Railway's database import can use `database.sql` once. Do not load `seed.sql`.

## cPanel or Shared Hosting

Create a database and non-root database user, import `database.sql`, upload the app, and set production values in the host's environment manager. Confirm that Apache `.htaccess` overrides are enabled and that the generated domain redirects to HTTPS.
