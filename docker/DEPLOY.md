# Deploying the queued intake on free tiers

One container runs nginx, php-fpm, the queue worker and the scheduler (`docker/supervisord.conf`), so it
fits a single free instance. Verify each provider's current free-plan limits before relying on them.

## How a report flows

```
device ── GET /api/upload-url?content_type=image/jpeg&size=N ──► presigned PUT URL + photo_key
device ── PUT photo ──────────────────────────────────────────► R2 private bucket (incoming/…)
device ── POST /api/reports {idempotency_key, photo_keys, …} ─► validate, claim key, push job, 202
worker ── ProcessIncomingReport (retries 5s,15s,45s,2m,5m) ───► MySQL row + photos in R2 public bucket
device ── GET /api/reports/{idempotency_key} ─────────────────► queued | done + CP-reference | failed + reason
```

A retry with the same `idempotency_key` never creates a second report (cache claim first, unique index last).

## 1. Cloudflare R2

1. Create two buckets: `civicpatrol-incoming` (keep **private**) and `civicpatrol-photos`.
2. `civicpatrol-photos` → Settings → enable public access (r2.dev URL, or a custom domain). Put that URL in `R2_PUBLIC_URL`.
3. `civicpatrol-incoming` → Settings → **CORS policy** (browser/PWA uploads need it):
   ```json
   [{"AllowedOrigins": ["https://your-service.koyeb.app"], "AllowedMethods": ["PUT"],
     "AllowedHeaders": ["Content-Type"], "MaxAgeSeconds": 3600}]
   ```
4. `civicpatrol-incoming` → Settings → **Object lifecycle rule**: delete objects under `incoming/` after 1 day
   (removes uploads that were never reported).
5. R2 → Manage API tokens → create a token with *Object Read & Write* on both buckets. Copy the Access Key ID,
   Secret and the account endpoint `https://<ACCOUNT_ID>.r2.cloudflarestorage.com`.

## 2. Upstash Redis

Create a database, copy the **Endpoint** and **Password** into `REDIS_HOST` / `REDIS_PASSWORD`
(`REDIS_SCHEME=tls`, `REDIS_CLIENT=predis`). Keep `REDIS_QUEUE_BLOCK_FOR=25`: without it an idle worker polls
Redis several times per `--sleep` interval and can use up a small monthly command quota in days. Watch the
Upstash dashboard for the first week and adjust.

## 3. MySQL

The app is MySQL (not Postgres). Use any managed MySQL with a free tier, or the one in `docker-compose.yml` locally.
Paste its credentials into `DB_*`. With the TLS requirement, also set `MYSQL_ATTR_SSL_CA`.

## 4. Deploy on Koyeb (recommended: no idle spin-down, so the worker keeps running)

1. Push this repo to GitHub. Koyeb → Create service → GitHub → pick the repo.
2. Builder: **Dockerfile**. Instance: the free instance. Port **8000** (HTTP), health check path `/up`.
3. Environment variables: everything from `docker/free-tier.env.example`, with your keys pasted in. Mark the secrets as secrets.
4. Deploy. First boot runs the migrations (`RUN_MIGRATIONS=true`); set it to `false` afterwards if you prefer.
5. Seed once if you need the demo/admin accounts: Koyeb shell → `php artisan db:seed --force`.

**Render instead:** New → Web Service → Docker, free instance, same env vars (`PORT` is provided by Render).
Free Render web services sleep after idle time, which also stops the queue worker and scheduler; queued reports
then wait until the next visit wakes it. Use Koyeb for the always-on worker.

Memory: php-fpm is capped at 4 on-demand workers, the queue worker restarts above 100 MB. I have not measured the
total on a real instance. If it is tight, lower `pm.max_children` in the Dockerfile.

## 5. Try it

```sh
BASE=https://your-service.koyeb.app
curl "$BASE/api/upload-url?content_type=image/jpeg&size=$(stat -c%s photo.jpg)"   # → photo_key, upload_url, headers
curl -X PUT -H "Content-Type: image/jpeg" --data-binary @photo.jpg "<upload_url>"
curl -X POST "$BASE/api/reports" -H "Content-Type: application/json" -d '{
  "idempotency_key": "'$(uuidgen)'", "category": "road", "latitude": 7.3085, "longitude": 125.6850,
  "description": "Deep pothole in the middle of the road.", "photo_keys": ["<photo_key>"]}'
curl "$BASE/api/reports/<idempotency_key>"
```

## Local test

```sh
docker compose up --build      # app on :8000 with MySQL and Redis; photos still use your R2 buckets
```

## Limits to know

- A presigned PUT cannot enforce a maximum size. The API checks the declared `size`, the worker refuses stored
  objects over 10 MB, and the lifecycle rule clears leftovers. Uploading is public (throttled per IP), like the web form.
- `POST /api/reports` shares the web form's limit of 20 reports/hour/IP (`report-submissions`).
- The web form (`POST /reports`) is unchanged and still saves synchronously. Moving it onto this flow is a separate job.
