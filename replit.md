# Telegram Bot CC Checker - IRUMA

## IMPORTANTE: Configuracion Actual (Diciembre 2025)
**Este Replit es SOLO para actualizaciones y deploy. El bot NO se ejecuta aqui.**
**El bot corre en VPS: https://devsuroeoer.hopto.org**

### Deploy Automatico (RECOMENDADO):
El Agent ejecuta automaticamente: `bash auto_deploy.sh`
- Usa la contraseña SSH guardada en Secrets (VPS_SSH_PASSWORD)
- No requiere interaccion manual
- Guarda estado en deploy_status.json

### Para hacer Deploy Manual:
1. Abre la Shell de Replit
2. Ejecuta: `bash auto_deploy.sh`

### Comandos Disponibles:
- `bash auto_deploy.sh` - **Deploy automatico completo** (usa Secrets)
- `bash DEPLOY_VPS.sh` - Deploy interactivo (pide datos)
- `bash sync_to_vps.sh` - Solo subir archivos (rapido)
- `bash check_vps.sh` - Ver estado del bot en VPS

### Archivos de Deploy:
- `auto_deploy.sh` - **Script principal automatico** (usa VPS_SSH_PASSWORD)
- `deploy.config` - Configuracion del VPS (IP, dominio, tokens)
- `deploy_status.json` - Estado del ultimo deploy
- `DEPLOY_VPS.sh` - Deploy interactivo legacy
- `sync_to_vps.sh` - Sincronizacion rapida de archivos
- `check_vps.sh` - Verificar estado del bot

### Ultimo Deploy:
- **Fecha:** 2025-12-12 07:12:00
- **Estado:** Exitoso
- **Archivos:** 602
- **SSL:** Activo
- **Webhook:** Configurado

## Overview
A PHP Telegram bot designed for educational purposes, focused on card validation functionalities. The bot interacts with users via Telegram messages, providing various tools for card checking, generation, and BIN lookups. It features a robust user management system, premium subscriptions, and an antispam mechanism. The project aims to provide a comprehensive, interactive, and educational platform for learning about card processing and validation within the Telegram environment, rebranded with an "Iruma" anime theme.

## User Preferences
- Language: Spanish preferred for communication

## System Architecture
The bot is built with PHP 8.2, utilizing a custom framework to interact with the Telegram Bot API. It operates as a Telegram Bot webhook receiver.

**Key Architectural Decisions & Features:**
-   **UI/UX:** Features a redesigned interface with box-drawing characters and premium styling, improved inline keyboard layouts with emojis, and visual processing indicators. The branding has been updated to an "Iruma" anime theme.
-   **Data Persistence:** User data (registered users, premium status, generated keys, admins) is managed through PostgreSQL and synchronized with local JSON files (`data/users.json`, `data/premium.json`, `data/keys.json`, `data/admins.json`) to ensure data integrity and prevent loss on restarts.
-   **Automated Setup & Configuration:** The bot features automatic webhook configuration on startup, adapting to Replit's dynamic `REPLIT_DEV_DOMAIN`. It also automatically sets up necessary directories, initializes the PostgreSQL database, and syncs user data.
-   **User Management:** Includes commands for user identification (`/myid`, `/info`), premium subscription management (`/padd`, `/premove`, `/buy`, `/me`), and an owner-controlled broadcast system (`/broadcast`).
-   **Card Functionalities:** Provides commands for random card generation (`/cc`), specific card generation (`/gen`), and BIN lookup (`/bin`).
-   **Security & Permissions:** Implements robust owner and admin permission checks, ensuring secure command execution.
-   **Templating System:** Gateway responses are configurable via a template system, allowing for dynamic and consistent messaging.
-   **Antispam System:** Includes an antispam mechanism (`Tool/army.php`).
-   **Database:** Leverages Replit's integrated PostgreSQL database for all data storage, with tables for users, premium times, groups, antispam, bins, and more.
-   **Core Functions:** Centralized core functions in `Fucnew.php` and `Telegram.php` for API interaction.
-   **Gateways:** Integrates with various payment gateways for card processing, with a focus on consistent classic gate message styling.

**Project Structure Highlights:**
-   `/index.php`: Main bot entry point.
-   `/config.php`: Centralized configuration.
-   `/data/`: Persistent user data storage.
-   `/Gateway/`: Payment gateway integrations.
-   `/Encryptions/`: Adyen encryption modules.
-   `/Tool/`: Utility tools, including auto-registration, templates, and country data.
-   `/UIHelper.php`: Manages premium UI elements and message formatting.

## VPS Deployment (December 2025)
-   **Estado:** Bot funcionando en VPS Hostinger
-   **IP VPS:** 85.31.233.46
-   **Dominio:** devsuroeoer.hopto.org
-   **Webhook:** https://devsuroeoer.hopto.org/index.php
-   **Scripts disponibles:**
    -   `actualizar_vps.sh` - Subir cambios a la VPS
    -   `verificar_vps.sh` - Ver estado del bot en VPS
    -   `VPS_DEPLOY_STATUS.md` - Documento de estado completo

## Proxy System (Updated December 2025)
-   **ProxyManager.php:** Centralized proxy management with validation, rotation, and fallback.
    - Todas las funciones de proxy (`socks5()`, `rotate()`, `Rotate_V2()`, `BotProxyUser()`, `BotProxyUrl()`) están centralizadas aquí
    - Filtra automáticamente comentarios (líneas que empiezan con #) de archivos de proxy
    - Incluye fallback a variables de entorno `DEFAULT_PROXY` y `PROXY_AUTH`
-   **Proxy Files:**
    -   `proxies.txt`: List of HTTP proxies (99 proxies disponibles)
    -   `soip.txt`: SOCKS5/HTTP proxy servers validados (13 proxies activos)
    -   `rotate.txt`: Authentication credentials for rotating proxies (formato: usuario:contraseña)
-   **Funciones Globales Disponibles:**
    -   `socks5()` - Obtiene proxy aleatorio de soip.txt
    -   `rotate()` - Obtiene credenciales de rotación
    -   `setupCurlProxy($ch)` - Configura proxy en curl handle automáticamente
    -   `getRandomProxy()` - Obtiene proxy aleatorio de proxies.txt
-   **Validation Tool:** `validate_proxies.php` - Script to test and filter working proxies
-   **VPS Migration:** Complete guide in `INSTRUCCIONES_VPS_HOSTINGER.md`

## Recent Changes (December 2025)

### TERMUX Console LIBRE - Actualizado (13 Diciembre 2025)
-   **Archivos:** 
    -   `Tool/termux.php` - Comandos del bot de Telegram
    -   `web/termux/index.html` - Consola web interactiva
    -   `web/termux/execute.php` - Backend que ejecuta comandos reales
    -   `web/termux/console.php` - Servidor de la consola
    -   `termux_data/` - Directorio donde se guardan instalaciones por usuario
    -   `data/termux_passwords.json` - Contraseñas de acceso
-   **Descripción:** Consola LIBRE que ejecuta CUALQUIER comando Linux en el servidor
-   **Comandos del Bot:**
    -   `/termux` - Abre el panel principal
    -   `/termux_auth [pass]` - Autenticarse con contraseña
    -   `/termuxpass [pass]` - (Solo Owner) Crear nueva contraseña
    -   `/termuxlist` - (Solo Owner) Ver lista de contraseñas
    -   `/termuxdel [id]` - (Solo Owner) Eliminar contraseña
    -   `/termuxhelp` - Ver ayuda
-   **Características de la Consola LIBRE:**
    -   Ejecuta comandos reales en el servidor (ls, cd, git, python, pip, etc.)
    -   Las instalaciones se GUARDAN en la VPS por usuario
    -   Cada usuario tiene su propio directorio de trabajo persistente
    -   Historial de comandos con flechas arriba/abajo
    -   Scripts de instalación rápida (BinsGenRH, BraintreeCHK)
    -   Seguridad: Comandos peligrosos bloqueados, timeout de 30 segundos
    -   Logs de todos los comandos en `logs/termux_commands.log`
-   **Comandos Permitidos:**
    -   Navegación: ls, cd, pwd, mkdir, find
    -   Archivos: cat, head, tail, cp, mv, touch, nano
    -   Paquetes: apt install, pip install, npm install
    -   Git: git clone, git pull, git status
    -   Python: python3, pip3
    -   Y muchos más (usa 'help' en la consola para ver todos)
-   **URL de la consola:** `https://[tu-dominio]/web/termux/`

### Bug Fix - Botones Auth y CC Charge no respondían (12 Diciembre 2025)
-   **Archivo:** `index.php`
-   **Problema:** Los botones "Auth" y "CC Charge" no cargaban cuando el mensaje no era una respuesta
-   **Causa:** Los callbacks usaban `IdiomaUser($queryOriginId)` donde `$queryOriginId` era `null` cuando el mensaje no era respuesta a otro
-   **Solución:** Se agregó fallback a `$queryUserId`: `$userIdForLang = $queryOriginId ?? $queryUserId;`
-   **Callbacks corregidos:** 16 en total (auth, auth2, gcharg, mass, cchae2, cchae3, charged4-6, tpgate, tpbuild, tpusr, tool, cfrres, scrap, ext)

### TLV Gate - Color Buttons Added
-   **Archivo:** `Gateway/CCN/tlv.php`
-   **Cambios:**
    -   Agregado emoji 🟥 al mensaje inicial de "WAIT A FEW SECONDS"
    -   Agregados emojis de color rotativos (🟧, 🟪, 🟦) durante el procesamiento
    -   Agregados emojis de estado final: 🟩 para Approved, ❌ para Declined
    -   Ahora el TLV tiene botones de color igual que el gate .ZS

### Bug Fix - Multiple User Requests
-   **Archivo:** `index.php`
-   **Cambios:**
    -   Agregado `set_time_limit(0)` para evitar timeouts en peticiones largas
    -   Agregado `fastcgi_finish_request()` para liberar la conexión con Telegram inmediatamente
    -   Esto permite que el bot procese múltiples peticiones de diferentes usuarios simultáneamente

### Gates Updated with Color Emojis (December 2025)
Los siguientes gates fueron actualizados para usar emojis de color estandarizados:
-   **Patrón de colores:**
    -   🟥 = Estado inicial "WAIT A FEW SECONDS"
    -   🟧🟪🟦 = Estados de procesamiento
    -   🟩 = Approved
    -   ❌ = Declined
-   **Gates actualizados:**
    -   `Gateway/Free/lazuu.php` (.ZS) - Ya tenía emojis, verificado
    -   `Gateway/Free/nks.php` - Actualizado status y emojis
    -   `Gateway/Free/chk.php` - Actualizado PROCESSING 🟦 y status finales
    -   `Gateway/Free/mbt.php` - Actualizado PROCESSING 🟦 y status finales
    -   `Gateway/Free/sfp.php` - Actualizado PROCESSING 🟦 y status finales
    -   `Gateway/Free/au.php` - Actualizado PROCESSING 🟧🟦
    -   `Gateway/Free/at.php` - Actualizado PROCESSING 🟦
    -   `Gateway/CCN/tlv.php` - Emojis rotativos completos con retry

## External Dependencies
-   **Telegram Bot API:** Primary interaction platform.
-   **PostgreSQL:** Replit's integrated database for all persistent data storage.
-   **Composer Packages:**
    -   `Capsolver/`: For CAPTCHA solving.
    -   `guzzlehttp/guzzle`: HTTP client for external requests.
-   **Node.js Modules:** Utilized for specific encryption features (e.g., Adyen) and multi-threaded processing.