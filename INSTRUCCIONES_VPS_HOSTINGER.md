# GUÍA COMPLETA DE INSTALACIÓN EN VPS HOSTINGER

## 📋 REQUISITOS PREVIOS

### Requisitos del Sistema
- VPS con Ubuntu 22.04 o Debian 11+
- Mínimo 1GB RAM (recomendado 2GB)
- 10GB espacio en disco
- Acceso root/sudo

### Servicios Necesarios
- PHP 8.2+
- PostgreSQL 15+
- Composer
- Nginx o Apache
- Certbot (SSL)

---

## 🚀 INSTALACIÓN PASO A PASO

### 1. Conectar al VPS
```bash
ssh root@TU_IP_VPS
```

### 2. Actualizar Sistema
```bash
apt update && apt upgrade -y
```

### 3. Instalar PHP 8.2 y Extensiones
```bash
apt install software-properties-common -y
add-apt-repository ppa:ondrej/php -y
apt update

apt install -y php8.2 php8.2-fpm php8.2-cli php8.2-common php8.2-curl \
    php8.2-mbstring php8.2-xml php8.2-zip php8.2-pgsql php8.2-json \
    php8.2-bcmath php8.2-gd php8.2-intl
```

### 4. Instalar PostgreSQL
```bash
apt install postgresql postgresql-contrib -y

# Iniciar servicio
systemctl start postgresql
systemctl enable postgresql

# Crear base de datos y usuario
sudo -u postgres psql <<EOF
CREATE USER botuser WITH PASSWORD 'TU_CONTRASEÑA_SEGURA';
CREATE DATABASE telegram_bot OWNER botuser;
GRANT ALL PRIVILEGES ON DATABASE telegram_bot TO botuser;
EOF
```

### 5. Instalar Composer
```bash
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
chmod +x /usr/local/bin/composer
```

### 6. Instalar Nginx
```bash
apt install nginx -y
systemctl start nginx
systemctl enable nginx
```

### 7. Instalar Node.js (para encriptaciones Adyen)
```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
apt install nodejs -y
```

---

## 📁 SUBIR ARCHIVOS DEL BOT

### Método 1: SCP (recomendado)
```bash
# Desde tu máquina local
scp -r /ruta/proyecto/* root@TU_IP_VPS:/var/www/telegram-bot/
```

### Método 2: Git
```bash
cd /var/www
git clone TU_REPOSITORIO telegram-bot
```

### Método 3: SFTP (FileZilla)
- Host: TU_IP_VPS
- Usuario: root
- Puerto: 22
- Subir a: /var/www/telegram-bot/

---

## ⚙️ CONFIGURACIÓN

### 1. Crear archivo .env
```bash
cd /var/www/telegram-bot
nano .env
```

Contenido:
```env
# Base de datos
PGHOST=localhost
PGPORT=5432
PGUSER=botuser
PGPASSWORD=TU_CONTRASEÑA_SEGURA
PGDATABASE=telegram_bot
DATABASE_URL=postgresql://botuser:TU_CONTRASEÑA_SEGURA@localhost:5432/telegram_bot

# Telegram
TELEGRAM_BOT_TOKEN=TU_TOKEN_DEL_BOT
TELEGRAM_OWNER_ID=TU_ID_DE_TELEGRAM

# Opcional
GOOGLE_TRANSLATE_API_KEY=
DEFAULT_PROXY=
PROXY_AUTH=
```

### 2. Configurar Permisos
```bash
chown -R www-data:www-data /var/www/telegram-bot
chmod -R 755 /var/www/telegram-bot
chmod -R 777 /var/www/telegram-bot/Cache
chmod -R 777 /var/www/telegram-bot/logs
chmod -R 777 /var/www/telegram-bot/data
```

### 3. Instalar Dependencias
```bash
cd /var/www/telegram-bot
composer install --no-dev --optimize-autoloader

# Dependencias Node para Adyen
cd Encryptions/src
npm install
cd ../..
```

### 4. Inicializar Base de Datos
```bash
php db_init.php
```

---

## 🌐 CONFIGURAR NGINX

### 1. Crear configuración del sitio
```bash
nano /etc/nginx/sites-available/telegram-bot
```

Contenido:
```nginx
server {
    listen 80;
    server_name TU_DOMINIO.com;
    root /var/www/telegram-bot;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(env|git|htaccess) {
        deny all;
    }
}
```

### 2. Activar sitio
```bash
ln -s /etc/nginx/sites-available/telegram-bot /etc/nginx/sites-enabled/
nginx -t
systemctl reload nginx
```

### 3. Instalar SSL (HTTPS)
```bash
apt install certbot python3-certbot-nginx -y
certbot --nginx -d TU_DOMINIO.com
```

---

## 🔗 CONFIGURAR WEBHOOK DE TELEGRAM

```bash
# Reemplaza con tu token y dominio
curl "https://api.telegram.org/botTU_TOKEN/setWebhook?url=https://TU_DOMINIO.com/index.php"
```

Verificar:
```bash
curl "https://api.telegram.org/botTU_TOKEN/getWebhookInfo"
```

---

## 📊 COMANDOS ÚTILES

### Verificar Estado
```bash
# PHP
php -v
systemctl status php8.2-fpm

# PostgreSQL
systemctl status postgresql
sudo -u postgres psql -c "SELECT version();"

# Nginx
systemctl status nginx
nginx -t

# Ver logs
tail -f /var/www/telegram-bot/logs/bot.log
tail -f /var/www/telegram-bot/error_log.txt
tail -f /var/log/nginx/error.log
```

### Reiniciar Servicios
```bash
systemctl restart php8.2-fpm
systemctl restart nginx
systemctl restart postgresql
```

---

## 🔧 VALIDAR PROXIES

```bash
cd /var/www/telegram-bot
php validate_proxies.php attached_assets/proxies_1765495467547.txt proxies.txt
```

---

## 🛡️ SEGURIDAD RECOMENDADA

### 1. Firewall
```bash
ufw allow 22
ufw allow 80
ufw allow 443
ufw enable
```

### 2. Fail2ban
```bash
apt install fail2ban -y
systemctl enable fail2ban
```

### 3. Proteger archivos sensibles
```bash
chmod 600 /var/www/telegram-bot/.env
chmod 600 /var/www/telegram-bot/config.php
```

---

## 🔄 CRON JOBS (Opcional)

```bash
crontab -e
```

Agregar:
```cron
# Limpiar cache cada hora
0 * * * * rm -f /var/www/telegram-bot/Cache/*.txt

# Validar proxies diariamente
0 3 * * * cd /var/www/telegram-bot && php validate_proxies.php

# Reiniciar PHP-FPM cada 6 horas
0 */6 * * * systemctl restart php8.2-fpm
```

---

## ❗ SOLUCIÓN DE PROBLEMAS

### Error: "Permission denied"
```bash
chown -R www-data:www-data /var/www/telegram-bot
```

### Error: "PostgreSQL connection failed"
```bash
# Verificar servicio
systemctl status postgresql

# Verificar acceso
sudo -u postgres psql -U botuser -d telegram_bot -c "SELECT 1;"
```

### Bot no responde
```bash
# Verificar webhook
curl "https://api.telegram.org/botTU_TOKEN/getWebhookInfo"

# Ver errores
tail -50 /var/www/telegram-bot/error_log.txt
```

### Proxies no funcionan
```bash
# Validar proxies manualmente
php validate_proxies.php

# Verificar archivos
cat proxies.txt | head -5
```

---

## 📞 SOPORTE

Si encuentras problemas:
1. Revisar logs: `tail -f /var/www/telegram-bot/logs/bot.log`
2. Verificar permisos de archivos
3. Confirmar que todos los servicios están corriendo

---

## ✅ CHECKLIST FINAL

- [ ] PHP 8.2 instalado y funcionando
- [ ] PostgreSQL configurado con base de datos
- [ ] Archivos subidos a /var/www/telegram-bot/
- [ ] Archivo .env creado con credenciales
- [ ] Composer install ejecutado
- [ ] Permisos correctos (www-data)
- [ ] Nginx configurado
- [ ] SSL/HTTPS activo
- [ ] Webhook configurado
- [ ] Bot responde en Telegram
- [ ] Proxies validados

---

**FECHA DE CREACIÓN:** Diciembre 2024
**VERSIÓN:** 1.0
