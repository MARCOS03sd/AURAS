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
├── Telegram.php           # Telegram API wrapper
├── database/              # Database documentation
│   └── database_structure.sql # SQL schema (PostgreSQL)
├── Gateway/               # Payment gateway integrations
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
- `TELEGRAM_BOT_TOKEN` - Bot token from @BotFather
- `TELEGRAM_OWNER_ID` - Your Telegram user ID

Database variables are automatically provided by Replit:
- `PGHOST`, `PGUSER`, `PGPASSWORD`, `PGDATABASE`, `PGPORT`

## Database
Uses Replit's integrated PostgreSQL database. All tables are created automatically.

Tables: usuarios, prmiumtime, grupos, antispam, antispampremiun, gruoptime, bins, Amx_cookie, etc.

## Dependencies
PHP dependencies (Composer):
- `Capsolver/` - CAPTCHA solving

Node.js dependencies (for encryption):
- `Encryptions/` - Adyen encryption
- `MultiHilos/` - Multi-threaded processing

## Recent Changes (December 2025)
- **MAJOR: Migrated from external MySQL to Replit PostgreSQL**
  - All mysqli_* functions converted to pg_* functions
  - Database connection now uses PGHOST, PGUSER, PGPASSWORD, PGDATABASE, PGPORT
  - Eliminated external database dependency (mysql-arturo.alwaysdata.net)
- Updated config.php for PostgreSQL connection
- Updated Tool/unchat.php, Tool/apodo.php, Gateway/CCN/Amx_Coookie.php
- All hardcoded MySQL connections removed
- Bot now runs without database connection errors

## Notes
- This is a Telegram bot webhook receiver
- Uses Replit's integrated PostgreSQL database (no external DB needed)
- Requires Node.js for some encryption features (Adyen)
- Bot must be configured with a webhook URL pointing to this server
