# Superteam Earn — Telegram Alerts Website (PHP + JS)

This package is a complete starter website that acts as the backend for a Telegram alerts bot.
Users will register via Telegram (bot) and control notification filters through this web UI.

## What's included
- `public/` — public web files (index, settings endpoints, webhook receiver).
- `src/` — PHP core: config, DB helper, Telegram sender, listings and matching helpers.
- `assets/` — CSS and JS for the frontend.
- `scripts/` — Cron scripts for polling/listings and sending notifications.
- `sql/schema.sql` — Database schema to create the necessary tables.

## Quick setup
1. Extract the ZIP to your PHP server (PHP 8+ recommended) with HTTPS.
2. Create a MySQL database and run `sql/schema.sql`.
3. Edit `src/config.php` to add DB credentials and `telegram.bot_token`.
4. Create a Telegram bot using @BotFather and set `bot_token` in config.
5. Set `public/webhook.php` as your bot webhook (or use polling).
6. Configure cron:
   - `php scripts/poller.php` every 5–15 minutes (if not using Superteam webhook)
   - `php scripts/notify_worker.php` every 1–5 minutes
   - `php scripts/cleanup.php` daily
7. Open `public/index.php` (or your domain) for the user web UI.

## Security notes
- Use HTTPS.
- Protect `src/config.php` from public access.
- Sanitize inputs before production use.

---
