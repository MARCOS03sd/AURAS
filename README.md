# TELEGRAM BOT CC CHECKER - IRUMA

<div align="center">

![Header](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=300&section=header&text=IRUMA%20BOT&fontSize=70&animation=fadeIn&fontAlignY=38&desc=Telegram%20CC%20Checker%20Bot&descAlignY=51&descAlign=62&fontColor=000000&descFontColor=000000)

<img src="https://readme-typing-svg.herokuapp.com?font=Fira+Code&size=30&pause=1000&color=FF0000&center=true&vCenter=true&width=600&lines=SISTEMA+DE+VALIDACION+AVANZADO;MULTIPLES+GATEWAYS+PREMIUM;PROCESAMIENTO+ULTRA+RAPIDO;MAXIMA+SEGURIDAD+GARANTIZADA" alt="Typing SVG" />

[![Replit](https://img.shields.io/badge/Desplegado%20en-Replit-FF5722?style=for-the-badge&logo=replit&logoColor=white&labelColor=000000)](https://replit.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-FF0000?style=for-the-badge&logo=php&logoColor=white&labelColor=000000)](https://php.net)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Replit-DC143C?style=for-the-badge&logo=postgresql&logoColor=white&labelColor=1a1a1a)](https://postgresql.org)
[![Telegram](https://img.shields.io/badge/Telegram-Bot-B22222?style=for-the-badge&logo=telegram&logoColor=white&labelColor=000000)](https://telegram.org)

</div>

---

## Descripcion

Bot de Telegram para validacion de tarjetas mediante multiples gateways. Incluye sistema de usuarios premium, administracion completa, generador de tarjetas, y procesamiento masivo multi-hilo.

---

## Caracteristicas Principales

| Funcionalidad | Descripcion |
|--------------|-------------|
| **Validacion Multi-Gateway** | Soporte para multiples procesadores de pago |
| **Resolucion de CAPTCHA** | Integracion con Capsolver |
| **Encriptacion Adyen** | Sistema de encriptacion seguro |
| **Procesamiento Multi-hilo** | Validaciones masivas eficientes |
| **Panel de Administracion** | Control total del sistema |
| **Sistema de Logs** | Monitoreo completo de actividades |
| **Base de Datos PostgreSQL** | Almacenamiento robusto en Replit |
| **Webhook Automatico** | Configuracion automatica del webhook de Telegram |

---

## Tecnologias Utilizadas

- **PHP 8.2+** - Backend robusto
- **PostgreSQL** - Base de datos Replit (Neon-backed)
- **Telegram Bot API** - Interfaz de usuario
- **Composer** - Gestion de dependencias
- **cURL & HTTP Clients** - Comunicacion con APIs
- **Multi-threading** - Procesamiento paralelo

---

## Estructura del Proyecto

```
telegram-bot-cc-checker/
├── admin/                  # Panel de administracion
├── adyen/                  # Integracion con Adyen
├── Capsolver/              # Servicios de resolucion de CAPTCHA
├── V2SOLVER/               # Solver alternativo
├── data/                   # Datos JSON (users, premium, admins, keys)
├── database/               # Estructura SQL y config ejemplo
├── Encryptions/            # Sistema de encriptacion
├── Gateway/                # Gateways de validacion
│   ├── CCN/               # Gateways premium con cargo
│   ├── CCN CHARGED/       # Gateways con cargo confirmado
│   ├── Free/              # Gateways gratuitos
│   ├── Funtcion/          # Funciones de gateway
│   └── mass/              # Procesamiento masivo
├── logs/                   # Archivos de registro
├── MultiHilos/             # Procesamiento multi-hilo
├── Tool/                   # Herramientas auxiliares
├── Tool_Admin/             # Herramientas de administracion
├── traductor/              # Sistema de traduccion
├── vendor/                 # Dependencias Composer
├── config.php              # Configuracion principal
├── index.php               # Archivo principal (webhook)
├── start.sh                # Script de inicio
├── install_dependencies.sh # Instalador de dependencias
├── setup_webhook.php       # Configurador de webhook
├── db_init.php             # Inicializador de base de datos
├── sync_users.php          # Sincronizador de usuarios
└── show_status.php         # Mostrar estado del bot
```

---

## INSTALACION EN REPLIT

### Paso 1: Crear Base de Datos PostgreSQL

En Replit, ve a la pestana **Database** y crea una base de datos PostgreSQL.
Esto configurara automaticamente las variables:
- `DATABASE_URL`
- `PGHOST`
- `PGUSER`
- `PGPASSWORD`
- `PGDATABASE`
- `PGPORT`

### Paso 2: Configurar Secrets (Variables de Entorno)

Ve a la pestana **Secrets** en Replit y agrega:

| Secret | Valor | Descripcion |
|--------|-------|-------------|
| `TELEGRAM_BOT_TOKEN` | `Tu_Token_De_BotFather` | Token del bot de Telegram |
| `TELEGRAM_OWNER_ID` | `Tu_ID_Telegram` | Tu ID de usuario de Telegram (admin) |

### Paso 3: Instalar Dependencias

Ejecuta en la terminal de Replit (Shell):

```bash
# Instalar todas las dependencias
bash install_dependencies.sh
```

Este script instala automaticamente:
- Dependencias principales (Composer)
- Capsolver
- V2SOLVER
- Traductor
- Inicializa la base de datos

### Paso 4: Iniciar el Bot

```bash
# Iniciar el bot
bash start.sh
```

El script `start.sh` realiza automaticamente:
1. Verifica configuracion
2. Crea directorios necesarios
3. Inicializa la base de datos
4. Sincroniza usuarios
5. Configura el webhook
6. Verifica dependencias
7. Muestra estado del bot
8. Inicia el servidor en puerto 5000

---

## COMANDOS BASH RAPIDOS

```bash
# Ver estado del bot
php show_status.php

# Inicializar/reiniciar base de datos
php db_init.php

# Sincronizar usuarios (JSON <-> PostgreSQL)
php sync_users.php

# Configurar webhook manualmente
php setup_webhook.php

# Iniciar servidor manualmente
php -S 0.0.0.0:5000

# Verificar webhook de Telegram
curl "https://api.telegram.org/bot$TELEGRAM_BOT_TOKEN/getWebhookInfo"
```

---

## USO DEL BOT

### Comandos Principales

| Comando | Descripcion | Ejemplo |
|---------|-------------|---------|
| `!chk` | Validacion basica | `!chk 4111111111111111\|12\|25\|123` |
| `!mass` | Procesamiento masivo | `!mass lista_de_tarjetas.txt` |
| `!bin` | Informacion del BIN | `!bin 411111` |
| `!gen` | Generar tarjetas | `!gen 411111xxxxxxxxxx` |

### Comandos de Administracion

| Comando | Descripcion | Acceso |
|---------|-------------|--------|
| `.ban` | Banear usuario | Admin |
| `.gn` | Generar keys premium | Owner |
| `.stats` | Estadisticas del sistema | Admin |

---

## MIGRACION A VPS HOSTINGER

<div align="center">

<img src="https://readme-typing-svg.herokuapp.com?font=Fira+Code&size=28&pause=1000&color=FF0000&center=true&vCenter=true&width=700&lines=GUIA+DE+MIGRACION+A+VPS;DESDE+REPLIT+A+HOSTINGER" alt="Typing SVG" />

</div>

### Prerrequisitos en VPS

```bash
# Requisitos minimos
PHP 8.0+ con extensiones: curl, pgsql, json, mbstring, zip
PostgreSQL 12+
Composer
Acceso SSH
```

### Paso 1: Descargar desde Replit

1. En Replit, ve a **Files** (panel izquierdo)
2. Haz clic en los **3 puntos (...)** arriba del panel
3. Selecciona **"Download as zip"**
4. Se descarga todo el proyecto como `.zip`

### Paso 2: Subir a VPS Hostinger

```bash
# Conectar por SSH
ssh usuario@tu-ip-hostinger

# Crear directorio
mkdir -p /var/www/telegram-bot
cd /var/www/telegram-bot

# Subir archivo zip desde tu PC (ejecutar en tu PC local)
scp proyecto.zip usuario@tu-ip-hostinger:/var/www/telegram-bot/

# Descomprimir en VPS
unzip proyecto.zip
```

### Paso 3: Instalar Dependencias en VPS

```bash
# Instalar extensiones PHP necesarias
sudo apt update
sudo apt install php8.2-pgsql php8.2-curl php8.2-json php8.2-mbstring php8.2-zip

# Instalar Composer si no existe
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Ir al directorio del bot
cd /var/www/telegram-bot

# Instalar dependencias
bash install_dependencies.sh
```

### Paso 4: Configurar PostgreSQL en VPS

```bash
# Instalar PostgreSQL
sudo apt install postgresql postgresql-contrib

# Acceder a PostgreSQL
sudo -u postgres psql

# Crear base de datos y usuario
CREATE DATABASE telegram_bot;
CREATE USER bot_user WITH PASSWORD 'tu_contraseña_segura';
GRANT ALL PRIVILEGES ON DATABASE telegram_bot TO bot_user;
\q

# Inicializar tablas
cd /var/www/telegram-bot
php db_init.php
```

### Paso 5: Configurar Variables de Entorno en VPS

Crear archivo `.env` o exportar variables:

```bash
# Crear archivo de entorno
cat > /var/www/telegram-bot/.env << 'EOF'
DATABASE_URL=postgresql://bot_user:tu_contraseña@localhost:5432/telegram_bot
PGHOST=localhost
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=tu_contraseña_segura
PGDATABASE=telegram_bot
TELEGRAM_BOT_TOKEN=tu_token_de_botfather
TELEGRAM_OWNER_ID=tu_id_telegram
REPLIT_DEV_DOMAIN=tu-dominio.com
EOF

# Cargar variables
source /var/www/telegram-bot/.env
export $(cat /var/www/telegram-bot/.env | xargs)
```

### Paso 6: Configurar Webhook

```bash
# Configurar webhook hacia tu VPS
curl -F "url=https://tu-dominio.com/index.php" \
     "https://api.telegram.org/bot$TELEGRAM_BOT_TOKEN/setWebhook"

# Verificar webhook
curl "https://api.telegram.org/bot$TELEGRAM_BOT_TOKEN/getWebhookInfo"
```

### Paso 7: Configurar Permisos

```bash
# Establecer propietario
sudo chown -R www-data:www-data /var/www/telegram-bot

# Permisos de archivos
sudo find /var/www/telegram-bot -type f -exec chmod 644 {} \;

# Permisos de directorios
sudo find /var/www/telegram-bot -type d -exec chmod 755 {} \;

# Permisos especiales para logs y data
sudo chmod -R 775 /var/www/telegram-bot/logs
sudo chmod -R 775 /var/www/telegram-bot/data
```

### Paso 8: Configurar Servicio Systemd

```bash
# Crear archivo de servicio
sudo nano /etc/systemd/system/telegram-bot.service
```

Contenido:
```ini
[Unit]
Description=Telegram Bot IRUMA
After=network.target postgresql.service

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/telegram-bot
EnvironmentFile=/var/www/telegram-bot/.env
ExecStart=/usr/bin/php /var/www/telegram-bot/index.php
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
```

```bash
# Habilitar y arrancar servicio
sudo systemctl daemon-reload
sudo systemctl enable telegram-bot
sudo systemctl start telegram-bot

# Verificar estado
sudo systemctl status telegram-bot
```

### Paso 9: Configurar Nginx (Opcional para Webhook)

```bash
sudo nano /etc/nginx/sites-available/telegram-bot
```

Contenido:
```nginx
server {
    listen 80;
    server_name tu-dominio.com;
    root /var/www/telegram-bot;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
    }
}
```

```bash
# Habilitar sitio
sudo ln -s /etc/nginx/sites-available/telegram-bot /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx

# Instalar SSL con Let's Encrypt
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d tu-dominio.com
```

---

## SOLUCION DE PROBLEMAS

| Problema | Solucion |
|----------|----------|
| **Bot no responde** | Verificar webhook: `curl "https://api.telegram.org/bot$TELEGRAM_BOT_TOKEN/getWebhookInfo"` |
| **Error de BD en Replit** | Verificar que PostgreSQL este creada en la pestana Database |
| **Error de BD en VPS** | Verificar credenciales en `.env` y que PostgreSQL este corriendo: `sudo systemctl status postgresql` |
| **Permisos denegados** | `sudo chown -R www-data:www-data /var/www/telegram-bot` |
| **Extension PHP faltante** | `sudo apt install php8.2-pgsql php8.2-curl` |
| **Webhook SSL error** | Instalar certificado SSL: `sudo certbot --nginx -d tu-dominio.com` |

---

## LOGS Y MONITOREO

```bash
# Ver logs del bot en Replit
tail -f logs/bot.log

# Ver logs de errores
tail -f logs/error.log

# En VPS - ver logs del servicio
sudo journalctl -u telegram-bot -f

# Ver estado actual
php show_status.php
```

---

## SEGURIDAD

- Las credenciales estan en variables de entorno (Secrets en Replit)
- La base de datos PostgreSQL tiene conexion segura
- Webhook configurado con HTTPS
- Sistema de logs para monitoreo
- Control de acceso por roles (Owner, Admin, Premium, Usuario)

---

## CONTACTO

<div align="center">

| Plataforma | Enlace |
|------------|--------|
| **Telegram** | [@MAT3810](https://t.me/MAT3810) |
| **Bot** | [@JRUMACHK_BOT](https://t.me/JRUMACHK_BOT) |

</div>

---

## DISCLAIMER

> **AVISO**: Este software es para fines educativos y de investigacion.
> El usuario es responsable del uso que haga del mismo.

---

<div align="center">

![Footer](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=100&section=footer&fontColor=FF0000)

**Ultima actualizacion**: Diciembre 2025 | **Desarrollado por**: [mat1520](https://t.me/MAT3810)

</div>
