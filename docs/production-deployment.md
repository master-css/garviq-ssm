# GarvIQ SMM production deployment (CloudPanel + Docker)

Target URL: https://smm.garviq.io
Branch: ai-worker

## Before deployment
1. Ensure DNS A/AAAA for smm.garviq.io points to the VPS. Do not change existing email/DNS records.
2. Build/publish the image with GitHub Actions: Actions → Publish Docker image → Run workflow on ai-worker. Check that it succeeds and publishes ghcr.io/master-css/garviq-ssm:latest. Make the GHCR package public if you want anonymous pulls; otherwise authenticate on the VPS with a GitHub token that has read:packages (keep the token out of chat and source control).
3. Copy compose.prod.yaml and this repo's .env.production.example to a private deployment directory on the VPS; rename the example to .env and fill every placeholder. Never commit .env.
4. Set GARVIQ_SMM_SSO_SECRET to the exact same secret already configured for garviq-backend. Do not generate a different one on only one side.
5. Generate APP_KEY using a one-off image command, then set it in .env. Generate Passport keys once in a one-off container and store both PEM values in .env as single lines with literal \n. Set strong unique DB_PASSWORD and REVERB_APP_SECRET.
6. Start with `docker compose -f compose.prod.yaml --env-file .env up -d`. Inspect logs and `docker compose -f compose.prod.yaml --env-file .env ps`.

## CloudPanel reverse proxy
- CloudPanel should own ports 80/443 and TLS for smm.garviq.io.
- Reverse proxy HTTP traffic to 127.0.0.1:8000.
- Reverb/WebSocket must proxy to 127.0.0.1:8080 with WebSocket upgrade headers (typically the /app path used by Laravel Reverb). The app's browser bundle is built for wss://smm.garviq.io:443.
- Do not enable the bundled Caddy profile; it would compete for ports 80/443.
- Do not expose PostgreSQL or Redis ports publicly.

## Important
- This Compose file creates a new PostgreSQL volume/database; it does not migrate any old TryPost data.
- Keep a VPS backup before first deployment and before schema migrations.
- SSO must be tested end-to-end after DNS/SSL, backend secret and panel API URL are verified.
- Optional Passport keys are required by the container entrypoint for production startup and must persist across recreations.
