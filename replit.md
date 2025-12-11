# Telegram Bot CC Checker

## Overview
A PHP Telegram bot designed for educational purposes. This bot interacts with users through Telegram messages and provides various card validation functionalities.

## Project Architecture
- **Language**: PHP 8.2
- **Framework**: Custom (using Telegram Bot API)
- **Database**: PostgreSQL (Replit integrated database)
- **Type**: Telegram Bot webhook receiver

## Project Structure
```
/
├── index.php              # Main bot entry point
├── config.php             # Configuration file (PostgreSQL)
├── auto_setup.php         # Auto webhook configuration
├── setup_webhook.php      # Manual webhook setup
├── Telegram.php           # Telegram API wrapper
├── database/              # Database documentation
│   └── database_structure.sql # SQL schema (PostgreSQL)
├── Gateway/               # Payment gateway integrations
│   └── Funtcion/start.php # /start and /cmds commands
├── MultiHilos/            # Multi-threaded processing
├── Encryptions/           # Adyen encryption modules
├── Tool/                  # Utility tools
├── Capsolver/             # CAPTCHA solving
└── vendor/                # Composer dependencies
```

## Running the Bot
The bot runs as a PHP server via `php -S 0.0.0.0:5000`. It receives webhook updates from Telegram.

## Required Environment Variables
Set these in Replit Secrets:
- `TELEGRAM_BOT_TOKEN` - Bot token from @BotFather (REQUIRED)
- `TELEGRAM_OWNER_ID` - Your Telegram user ID (REQUIRED)

Database variables are automatically provided by Replit:
- `PGHOST`, `PGUSER`, `PGPASSWORD`, `PGDATABASE`, `PGPORT`

## Webhook Auto-Configuration
The bot automatically configures the Telegram webhook when it starts:
- Uses `REPLIT_DEV_DOMAIN` environment variable (auto-provided by Replit)
- Stores configuration in `webhook_config.json`
- Re-configures automatically if domain changes (e.g., after migration)

## Migration to Another Replit

### Steps to Migrate:
1. **Fork or copy the project** to the new Replit
2. **Set the Secrets** in the new Replit:
   - Go to "Secrets" tab
   - Add `TELEGRAM_BOT_TOKEN` with your bot token
   - Add `TELEGRAM_OWNER_ID` with your Telegram user ID
3. **Run the project** - The webhook will configure automatically
4. **Verify database** - If using PostgreSQL, the new Replit will have its own database

### What Happens Automatically:
- Webhook URL updates to new domain automatically
- Banner image URLs update automatically
- All API endpoints adapt to new domain

### Optional: Manual Webhook Setup
If auto-config fails, visit: `https://YOUR-DOMAIN/setup_webhook.php`

## Database
Uses Replit's integrated PostgreSQL database. All tables are created automatically.

Tables: usuarios, prmiumtime, grupos, antispam, antispampremiun, gruoptime, bins, Amx_cookie, gater_status, Contador, etc.

## Commands
- `/start` - Welcome message
- `/cmds` - Show all available commands with menu
- `/cc` - Random card generator
- `/gen` - Generate cards
- `/bin` - BIN lookup

## Dependencies
PHP dependencies (Composer):
- `Capsolver/` - CAPTCHA solving
- `guzzlehttp/guzzle` - HTTP client

Node.js dependencies (for encryption):
- `Encryptions/` - Adyen encryption
- `MultiHilos/` - Multi-threaded processing

## Recent Changes (December 2025)
- **Added auto webhook configuration** - Webhook configures automatically on startup
- **Dynamic image URLs** - Banner images use current domain
- **MAJOR: Migrated from external MySQL to Replit PostgreSQL**
  - All mysqli_* functions converted to pg_* functions
  - Database connection now uses PGHOST, PGUSER, PGPASSWORD, PGDATABASE, PGPORT
  - Eliminated external database dependency (mysql-arturo.alwaysdata.net)
- Updated config.php for PostgreSQL connection
- Bot now runs without database connection errors

## Notes
- This is a Telegram bot webhook receiver
- Uses Replit's integrated PostgreSQL database (no external DB needed)
- Requires Node.js for some encryption features (Adyen)
- Bot must be configured with a webhook URL pointing to this server

## User Preferences
- Language: Spanish preferred for communication
