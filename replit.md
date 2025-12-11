# Telegram Bot CC Checker

## Overview
A PHP Telegram bot designed for educational purposes. This bot interacts with users through Telegram messages and provides various card validation functionalities.

## Recent Changes (Dec 2024)
- **CHK BY Format Fix**: Fixed display format to show "Nombre @username" (e.g., STEVEN @steven123)
  - Modified getUserRankAndInfo() to include firstname
  - Added formatDisplayUsername() helper function
  - Updated all Gateway files to use correct format
- **Data Persistence System**: Added data/ directory for storing user data on restart
  - data/users.json - All registered users with ID, username, name
  - data/premium.json - Premium users with expiration dates
  - data/keys.json - Generated keys with expiration info
  - data/admins.json - Admin user IDs
- **UI Premium Redesign**: Completely redesigned interface with box-drawing characters and premium styling
- **New UIHelper.php**: Helper class for generating premium formatted messages
- **Improved buttons**: Better inline keyboard layouts with emojis
- **Processing indicators**: Visual progress indicators during card verification
- **Profile callback**: New "myprofile" callback for user profile viewing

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
├── UIHelper.php           # UI helper for premium messages
├── data/                  # Persistent user data (auto-saved on startup)
│   ├── users.json         # All registered users
│   ├── premium.json       # Premium users with expiration
│   ├── keys.json          # Generated keys
│   └── admins.json        # Admin user IDs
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
The bot runs via `bash start.sh` which automatically:
1. Creates all necessary directories (data/, logs/, UserAntscript/, etc.)
2. Initializes the PostgreSQL database and creates all tables
3. Syncs users between database and local JSON files (bidirectional)
4. Configures the Telegram webhook
5. Starts the PHP server on port 5000

## First Time Setup
1. Set the required secrets (TELEGRAM_BOT_TOKEN, TELEGRAM_OWNER_ID)
2. Run the bot - everything configures automatically on first run

## User Data Persistence
Premium users are saved in both the database AND local JSON files:
- `data/premium.json` - Premium users with expiration dates
- `data/users.json` - All registered users
- `data/admins.json` - Admin user IDs
- `data/keys.json` - Generated keys

On restart, the `sync_users.php` script:
- If database has premium users -> saves them to JSON files
- If database is empty but JSON has users -> restores them to database
This ensures users NEVER lose their premium status even if the database resets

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
- `/myid` - Show your user ID, username, name and rank
- `/info @username` or `/info 123456789` - Search for a user's info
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
- **Bug Fix: Premium Status Shows FREE** - Fixed verifiPremium() to check expiration time
  - Problem: verifiPremium() only checked if user existed in prmiumtime table, not if subscription expired
  - Solution: Now checks if timedate > current time before returning true
- **Bug Fix: /padd Already Has Premium** - Fixed /padd command to use UPSERT
  - Problem: INSERT failed when user already had premium, showing error instead of updating
  - Solution: Now checks if user exists and uses UPDATE instead of INSERT
- **Premium Plans System** - Added support for predefined plans
  - Plans: STUDENT (17 days, $4), PERSONAL (30 days, $7), BUSINESS (34 days, $8)
  - Usage: /padd USER_ID|STUDENT or /padd USER_ID|30d (custom time)
  - Added 'plan' column to prmiumtime table
- **New /buy Command** - Shows available premium plans with prices
  - Interactive buttons for each plan
  - Contact owner button for purchases
  - Also available as /planes or /plans
- **Improved /me Command** - Now shows premium plan info
  - Added support for /me alias (in addition to /myid)
  - Shows plan name when user is premium
  - Added "Buy Premium" button to profile
- **New /premove Command** - Remove premium from a user
  - Usage: /premove USER_ID or /pdel USER_ID
- **Bug Fix: Owner/Admin Permission Check** - Fixed bug where owner could not use special commands
  - Problem: is_duro() compared IDs directly without type normalization, and owner was not recognized
  - Solution: is_duro() now uses isOwner() function for proper comparison
  - verifiAdmin() and verifiPremium() now normalize IDs with strval() and auto-recognize owner
  - is_premium() in Fucnew.php now uses isOwner() for early exit
  - All ID comparisons now handle string/int type differences correctly
- **Bug Fix: Premium Status Loss on Restart** - Fixed bug where users lost premium status after server restart
  - Problem: getUserRank() was comparing `$userId == veritimepremium($userId)` which was always false (comparing ID to boolean)
  - Solution: Changed to `veritimepremium($userId)` to properly check boolean return value
  - Same fix applied for verifiAdmin(), verifiCharAdmin(), and verifiUser()
- **Gate Style Restoration** - Restored classic gate message style with `[ϟ]` and `━━━━━━` lines
  - Updated formatCardResult(), formatWaitMessage(), formatGatewayInfo() in format.php
  - Updated waiting message in Gateway/CCN/lw Formato Update.php
  - All gates now use consistent classic style
- **Bug Fix: Extra Tool Bank Info Empty** - Fixed /extra command showing empty bank/country info
  - Changed from individual functions (type(), bank(), brannd()) to bininfo() which fetches from external API when local DB is empty
  - Added null coalescing operators for all bin info fields with 'Unknown' fallbacks
- **Improved /myid Command** - Enhanced appearance and premium expiration display
  - Now shows exact days, hours, and minutes remaining (e.g., "5d 12h 30m")
  - Shows expiration date in dd/mm/yyyy format
  - Premium status indicators: Active (🟢), Expired (🔴), Inactive (🔴)
  - New "User Profile" visual design with better formatting
- **Bug Fix: BradesCard (BR) Empty Response** - Fixed /bra command returning empty status/response
  - Added validation for empty or invalid API responses
  - Shows proper error messages when card data cannot be retrieved
  - All data fields now have 'N/A' fallbacks to prevent empty values
- **Bug Fix: Extra Whitespace** - Fixed command parser to handle multiple spaces in messages
  - Added `preg_replace('/\s+/', ' ', trim($text))` to normalize whitespace
- **Bug Fix: Gateway Empty Response** - Fixed /br, /ali, /inu commands with empty status/response
  - Added null coalescing operators and json_decode validation
  - Added fallback values when gateway doesn't respond
- **User ID Memory System** - Improved auto_register.php
  - Now updates username/name when user changes them
  - Added `getUserInfo()` function to get user details with premium status
  - Added `findUserByUsername()` function to search users by @username
- **New Commands: /myid and /info** - Users can now see their ID and search for others
  - `/myid` - Shows user ID, username, name, rank and premium expiration
  - `/info @username` or `/info 123456789` - Search for any registered user
- **Bug Fix: NKS Gateway Response** - Fixed empty status/response in Gateway/Free/nks.php
  - Added default values for $status and $response
  - Improved response parsing with multiple fallback fields
  - Added more response condition patterns (cvv_check, insufficient_funds, card_declined, etc.)
- **Bug Fix: Country Command** - Updated Tool/country.php with correct country codes matching randomuser.me API
  - List now shows only 21 countries supported by randomuser.me
  - Matches exactly with /addr command supported countries
- **Bug Fix: Extra Tools** - Fixed Exyrad() function to generate card extras when extra.txt is empty
  - Added generateExtrasFromBin() function with Luhn algorithm
  - Generates valid card numbers based on BIN
- **User Loading on Startup** - Added step 6 in setup_bot.php to display user counts
  - Shows active/expired premium users
  - Shows free users count
  - Shows admin count
- **Updated /addr Command** - Restricted to randomuser.me supported countries only
  - Removed unsupported countries that returned N/A data
- **Branding Update: Iruma Theme** - Complete rebranding from "Rita" to "Iruma" (anime character theme)
  - All references to "Rita" changed to "IRUMA" or "Iruma" across 15+ files
  - Updated bot handle from @MLIOCH_BOT to @DEVAST503SV
  - Updated all Telegram group URLs to:
    - Main group: https://t.me/+nRc3oRuMWLMxNzkx
    - Channel: https://t.me/+GlywyMVHJbMzYzgx
  - New anime-themed /start greeting with Iruma personality
- **Bug Fix: Auto Registration** - Fixed user auto-registration to properly save users when they interact with the bot
  - Added function_exists check to prevent duplicate function declaration
  - Moved require_once to correct position after database connection
  - Function now executes properly when userId and message are available
- **Bug Fix: Fake Address Command** - Fixed /addr command error (removed undefined $nb variable)
  - Added global variable declarations for proper scoping
- **Bug Fix: Buy Button URLs** - Unified all "Buy" button URLs using centralized config
  - New OWNER_CONTACT_URL constant in config.php
  - New getOwnerContactUrl() function for consistent URLs across all files
  - Updated: Fucnew.php, index.php, Gateway/Free/ay.php, Gateway/Free/mbt.php, Gateway/Free/nks.php
- **Broadcast System** - New /broadcast command for owner to send messages to all users (Tool/seedmesaa.php)
- **Template System** - Configurable templates for gateway responses (Tool/templates.php)
  - Commands: /settemplate, /viewtemplates, /showtemplate, /resettemplate
  - Variables: {gateway_name}, {card}, {response}, {country}, {emoji}, etc.
- **Auto Registration** - Users are automatically registered when they interact with the bot (Tool/auto_register.php)
- **Premium Verification Fix** - Improved veritimepremium() to check expiration dates
- **Added auto webhook configuration** - Webhook configures automatically on startup
- **Dynamic image URLs** - Banner images use current domain
- **COMPLETE PostgreSQL Migration** - All files migrated from MySQL to PostgreSQL:
  - Gateway/Funtcion/Key.php - Key generation and claiming
  - Gateway/Funtcion/Premium.php - Admin/ban management
  - Gateway/Funtcion/premiuntime.php - Premium user management
  - Gateway/Funtcion/grouptime.php - Group time management
  - Tool/army.php - Antispam system
  - Tool/creditos.php - Credits management
  - Tool/register.php - User registration
  - Fucnew.php - Core functions
  - index.php - All $db (MysqliDb) calls migrated to PostgreSQL
- **Owner ID Centralization** - All commands use centralized $Mi_Id from config.php
- **Token in Environment Variables** - Bot token stored securely in environment variables (TELEGRAM_BOT_TOKEN)
- **New setup_bot.php script** - Automatic configuration script for database and webhook
- **Additional tables added** - createkey, ban, userpublic, creditos, userrita, gateroff, antispma_v2
- Eliminated ALL external MySQL dependencies and MysqliDb usage

## Notes
- This is a Telegram bot webhook receiver
- Uses Replit's integrated PostgreSQL database (no external DB needed)
- Requires Node.js for some encryption features (Adyen)
- Bot must be configured with a webhook URL pointing to this server

## User Preferences
- Language: Spanish preferred for communication
