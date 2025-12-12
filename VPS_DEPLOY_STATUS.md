# ESTADO DEL DEPLOY A VPS - TELEGRAM BOT IRUMA

## ULTIMA ACTUALIZACION: 12 Diciembre 2025 - 06:40 UTC

## ✅ ESTADO: FUNCIONANDO

---

## DATOS DE LA VPS

| Campo | Valor |
|-------|-------|
| IP | 85.31.233.46 |
| Usuario | root |
| Puerto SSH | 22 |
| Dominio | devsuroeoer.hopto.org |
| Directorio Bot | /var/www/telegram-bot |

---

## ESTADO DEL DEPLOY

### COMPLETADO:
- [x] Conexion SSH verificada
- [x] PHP 8.2 instalado
- [x] PostgreSQL 16 instalado y configurado
- [x] Nginx instalado y configurado
- [x] Composer instalado
- [x] Certbot/SSL instalado y activo
- [x] Archivos del bot subidos a /var/www/telegram-bot
- [x] Archivo .env creado con credenciales
- [x] Permisos configurados (www-data)
- [x] Base de datos telegram_bot creada (usuario: bot_user)
- [x] Certificado SSL activo (Let's Encrypt)
- [x] Webhook configurado a https://devsuroeoer.hopto.org/index.php

### PENDIENTE:
- [x] Todo completado - Bot funcionando en VPS

### VERIFICADO:
- [x] Bot responde a /start
- [x] Bot responde a /cmds
- [x] Webhook funcionando (IP: 85.31.233.46)
- [x] Telegram conecta correctamente (91.108.5.152)

---

## CREDENCIALES BASE DE DATOS VPS

```
PGHOST=localhost
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=VBWhPEAf8FDU7kY2
PGDATABASE=telegram_bot
```

---

## VERIFICACION FINAL (12 Dic 2025)

| Servicio | Estado |
|----------|--------|
| HTTPS (443) | OK - Status 200 |
| PHP-FPM 8.2 | Activo |
| Nginx | Activo |
| PostgreSQL | Activo |
| SSL Certificate | Valido |
| Webhook Telegram | Configurado |

---

## COMANDOS UTILES

### Conectar a VPS:
```bash
ssh root@85.31.233.46
```

### Ver logs del bot:
```bash
ssh root@85.31.233.46 "tail -100 /var/www/telegram-bot/error_log.txt"
```

### Reiniciar servicios:
```bash
ssh root@85.31.233.46 "systemctl restart php8.2-fpm nginx"
```

### Ver estado de servicios:
```bash
ssh root@85.31.233.46 "systemctl status php8.2-fpm nginx postgresql"
```

### Verificar webhook:
```bash
curl "https://api.telegram.org/bot8392121956:AAFFsk9XBKWnNHduR2kv9uJtzxfK1XTqNik/getWebhookInfo"
```

---

## PARA ACTUALIZAR EL BOT EN VPS

Ejecutar desde Replit:
```bash
bash actualizar_vps.sh
```

---

## PARA CAMBIAR WEBHOOK

### A VPS:
```bash
bash cambiar_webhook_vps.sh
```

### A Replit:
```bash
# Reiniciar workflow de Telegram Bot en Replit
# El webhook se configura automaticamente al iniciar
```

---

## ARCHIVOS IMPORTANTES EN VPS

```
/var/www/telegram-bot/
├── index.php          # Entrada principal del bot
├── config.php         # Configuracion
├── .env               # Variables de entorno (NO COMPARTIR)
├── data/              # Datos de usuarios
├── logs/              # Logs del bot
├── Cache/             # Cache temporal
└── Gateway/           # Gateways de pago
```

---

## NOTAS

- El bot ahora corre 100% en la VPS
- Replit solo se usa para desarrollo/actualizaciones
- Para volver a usar Replit, reiniciar el workflow "Telegram Bot"

---

## CORRECCIONES AL DEPLOY (12 Dic 2025)

### Problemas corregidos en auto_deploy.sh:

1. **Variables no se expandían en heredocs**: Los heredocs usaban comillas simples (`<< 'EOF'`) que impedían la expansión de variables. Cambiado a heredocs sin comillas (`<< EOF`).

2. **Rutas hardcodeadas**: Cambiado `$VPS_DIR` por `/var/www/telegram-bot` para evitar problemas de expansión de variables en contexto SSH.

3. **Configuración PHP-FPM**: Agregada configuración para que php-fpm cargue las variables de entorno (`clear_env = no` y variables env[]).

4. **Servicio telegram-bot rediseñado**: El servicio ahora verifica que nginx y php-fpm estén activos en lugar de intentar ejecutar un servidor PHP built-in que conflictuaba con nginx.

5. **Servicios keepalive corregidos**: Ahora monitorean php-fpm y nginx en lugar del servicio telegram-bot.

### Arquitectura del bot en VPS:
```
Telegram --> HTTPS --> Nginx (puerto 443)
                         |
                         v
                    PHP-FPM 8.2
                         |
                         v
                    index.php
                         |
                         v
                    PostgreSQL
```
