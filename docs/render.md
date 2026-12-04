# Render Docker demo

This prepares the app only. Provisioning TiDB and creating/deploying the Render
service are separate steps.

## Render settings

| Setting | Value |
| --- | --- |
| Service | Web Service |
| Source | Connected GitHub repository `ikongdev/appointment-system` |
| Branch for review deployment | `deploy/render` (use `main` only after merge) |
| Language/runtime | Docker |
| Root directory | Repository root; leave the field blank |
| Dockerfile path | `./Dockerfile` |
| Docker build context | `.` |
| Docker Command | Leave blank; use the image command |
| Pre-deploy command | Leave blank on Free |
| Instance | Free |
| Region | Singapore; choose a nearby TiDB region during provisioning |
| Health check | `/up` |
| Auto-deploy | Off while reviewing and configuring the demo |

Render supplies `PORT` (normally `10000`). Apache listens on `0.0.0.0:$PORT`,
serves only `public/`, and runs in the foreground. No `artisan serve` is used.

Set these non-secret runtime variables:

| Variable | Value |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | The service's actual HTTPS URL |
| `APP_TIMEZONE` | `Asia/Manila` |
| `TRUST_PROXIES` | `true` (the service must be behind Render's proxy) |
| `LOG_CHANNEL` | `stderr` |
| `SESSION_DRIVER` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `sync` (no worker service is configured) |
| `MAIL_MAILER` | `log` (email delivery is not configured) |
| `DB_CONNECTION` | `mysql` |
| `MYSQL_ATTR_SSL_CA` | `/etc/ssl/certs/ca-certificates.crt` |

Supply `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` from
the intended TiDB connection panel. The image includes `pdo_mysql` and the system
CA bundle. Use TiDB's TLS endpoint; do not disable certificate validation.
The actual TiDB connection still needs verification after provisioning.

Set `APP_KEY` once as a secret runtime variable, keep the same value across
restarts/redeploys, and use that same key for the one-time setup commands below.
Generate it privately once using Laravel's key-generation tooling. Never put it
in a Docker build argument, Dockerfile, committed file, or build log. Startup
requires it and never regenerates it. Config caching happens only at runtime.

After building the image, this command displays a new key only in your private
local terminal (do not paste the output into chat or deployment logs):

```sh
docker run --rm --entrypoint php appointment-system:render artisan key:generate --show --no-interaction
```

Do not set `DB_URL` or `ASSET_URL` unless deliberately overriding this setup.
The image has no `.env` files, local database, uploads, or local dependency/build
directories. Dependencies and frontend assets are built from the lockfiles.

## Optional portfolio customer entry

After merging the Try as Customer feature into the deployed branch, set
`DEMO_LOGIN_ENABLED=true` in Render's environment and redeploy. It defaults to
`false`. The flag controls both the homepage button and the POST endpoint.
Each signed-out visitor gets a separate fictional customer account; no email is
sent. Entry is CSRF-protected and limited to five requests per minute per IP.
Existing signed-in accounts are kept, and refreshing the booking page does not
create another account. Normal registration and login remain available.

## One-time database setup with Render Free

Free services have no shell, one-off jobs, persistent disk, or paid pre-deploy
command. Run the same image on a machine with Docker, connecting to the external
TiDB database. This does not require a Render shell or any paid Render feature.

1. Build the reviewed commit locally:

   ```sh
   docker build -t appointment-system:render .
   ```

2. Outside the repository/build context, create a private Docker env file with
   the same `APP_KEY` and TiDB runtime settings listed above. Confirm its
   `DB_HOST`, `DB_DATABASE`, and `DB_USERNAME` identify the intended demo database.
   The machine running this command must be allowed to reach that TiDB endpoint.
   For the seeder, also provide temporary private values for
   `SEED_ADMIN_PASSWORD`, `SEED_STYLIST_PASSWORD`, and `SEED_CUSTOMER_PASSWORD`.
   Never commit the file or pass its contents as build arguments.

3. Run these once against that intended database, before opening the demo:

   ```sh
   docker run --rm --env-file /absolute/private/runtime.env --entrypoint php appointment-system:render artisan migrate --force --no-interaction
   docker run --rm --env-file /absolute/private/runtime.env --entrypoint php appointment-system:render artisan db:seed --class=DemoSeeder --force --no-interaction
   ```

   Migrations are incremental. DemoSeeder reuses its fictional accounts, catalog,
   settings, and schedules and preserves appointments. It does not reset existing
   seed-account passwords. Neither command runs automatically when the web
   container starts. Remove the seed-password variables from the web service
   after setup; keep them private wherever future explicit reseeding is needed.

4. Keep `APP_KEY` and database settings in Render's runtime environment. Only then
   start the service and check `/up`, `/`, login, and a customer booking.

Free service filesystems are ephemeral. Use the external TiDB database for
appointments, sessions, and database cache. A local SQLite file or local uploads
inside the container will not survive Render restarts. SQLite is included only
to support isolated container smoke checks with an external mounted volume.

References:
- https://render.com/docs/docker
- https://render.com/docs/web-services
- https://render.com/docs/free
- https://render.com/docs/deploys#pre-deploy-command
- https://laravel.com/docs/12.x/requests#configuring-trusted-proxies
