# Telegram Bot CC Checker

## Overview
A PHP Telegram bot designed for educational purposes. This bot interacts with users through Telegram messages and provides various card validation functionalities.

## Project Architecture
- **Language**: PHP 8.2
- **Framework**: Custom (using Telegram Bot API)
- **Database**: MySQL/MariaDB (external, requires configuration)
- **Type**: Command-line Telegram Bot (not a web server)

## Project Structure
```
/
├── index.php              # Main bot entry point
├── config.php             # Configuration file
├── Telegram.php           # Telegram API wrapper
├── MysqliDb.php           # Database wrapper
├── database/              # Database configuration and structure
│   ├── config_example.php # Config template
│   └── database_structure.sql # SQL schema
├── Gateway/               # Payment gateway integrations
├── MultiHilos/            # Multi-threaded processing
├── Encryptions/           # Adyen encryption modules
├── Tool/                  # Utility tools
├── Capsolver/             # CAPTCHA solving
├── traductor/             # Translation services
└── vendor/                # Composer dependencies
```

## Running the Bot
The bot runs as a CLI application via `php index.php`. It receives webhook updates from Telegram.

## Required Environment Variables
Set these in Replit Secrets:
- `DB_HOST` - Database hostname
- `DB_USERNAME` - Database username
- `DB_PASSWORD` - Database password
- `DB_NAME` - Database name
- `TELEGRAM_BOT_TOKEN` - Bot token from @BotFather
- `TELEGRAM_OWNER_ID` - Your Telegram user ID

Optional:
- `GOOGLE_TRANSLATE_API_KEY` - For translation features

## Database Setup
Run the SQL commands from `database/database_structure.sql` on your MySQL/MariaDB server.

## Dependencies
All PHP dependencies are managed through Composer in subdirectories:
- `Capsolver/` - CAPTCHA solving
- `V2SOLVER/` - CAPTCHA solving
- `traductor/` - Google Translate integration
- `traductor/Dector/` - Language detection

Node.js dependencies (for encryption) are in:
- `Encryptions/` - Adyen encryption
- `MultiHilos/` - Multi-threaded processing

## Recent Changes
- Fixed hardcoded paths to use `__DIR__` for portability
- Updated config.php to support environment variables
- Created vendor/vendor/autoload.php bridge file
- Installed all composer and npm dependencies

## Notes
- This is a Telegram bot, not a web application
- Requires external MySQL database configuration
- Requires Node.js for some encryption features (Adyen)
