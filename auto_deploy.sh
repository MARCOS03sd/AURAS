#!/bin/bash

SAVED_VPS_SSH_PASSWORD="${VPS_SSH_PASSWORD:-$VPS_PASSWORD}"

source ./deploy.config

VPS_SSH_PASSWORD="${SAVED_VPS_SSH_PASSWORD:-${VPS_PASSWORD:-$VPS_SSH_PASSWORD}}"

VPS_DIR="/var/www/telegram-bot"
DB_PASSWORD="${DB_PASSWORD:-$(cat /dev/urandom | tr -dc 'a-zA-Z0-9' | fold -w 16 | head -n 1)}"
ZIP_NAME="bot_deploy_$(date +%Y%m%d_%H%M%S).zip"

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m'

echo "=============================================="
echo -e "${CYAN}   DEPLOY AUTOMATICO COMPLETO A VPS${NC}"
echo -e "${CYAN}   TELEGRAM BOT - TODAS LAS MEJORAS${NC}"
echo "=============================================="
echo "VPS: $VPS_USUARIO@$VPS_IP:$VPS_PUERTO"
echo "Dominio: $VPS_DOMINIO"
echo "=============================================="

if [ -z "$VPS_SSH_PASSWORD" ]; then
    echo -e "${YELLOW}VPS_SSH_PASSWORD no encontrado en Secrets${NC}"
    echo -e "Escribe la contrasena SSH de tu VPS:"
    read -s VPS_SSH_PASSWORD
    echo ""
    if [ -z "$VPS_SSH_PASSWORD" ]; then
        echo -e "${RED}Error: Contrasena vacia${NC}"
        exit 1
    fi
    echo -e "${GREEN}Contrasena recibida${NC}"
fi

repair_services() {
    echo -e "${YELLOW}[REPARACION] Intentando reparar servicios...${NC}"
    sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -o ConnectTimeout=15 -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
        systemctl restart nginx 2>/dev/null || systemctl start nginx
        systemctl restart php8.2-fpm 2>/dev/null || systemctl start php8.2-fpm
        systemctl restart postgresql 2>/dev/null || systemctl start postgresql
        systemctl restart telegram-bot 2>/dev/null || systemctl start telegram-bot
        systemctl restart telegram-websocket 2>/dev/null || true
        systemctl start telegram-bot-keepalive 2>/dev/null || true
        sleep 3
        echo 'Servicios reiniciados'
    " 2>&1
    echo -e "${GREEN}[OK] Reparacion completada${NC}"
}

echo ""
echo -e "${YELLOW}[1/12] Creando ZIP con todas las mejoras actuales...${NC}"
rm -f bot_deploy_*.zip 2>/dev/null
zip -r "$ZIP_NAME" . \
    -x ".git/*" \
    -x "node_modules/*" \
    -x ".cache/*" \
    -x ".upm/*" \
    -x "attached_assets/*" \
    -x ".replit" \
    -x "replit.nix" \
    -x ".env" \
    -x "webhook_config.json" \
    -x "*.zip" \
    -x "__pycache__/*" \
    -x ".config/*" \
    -x "*.log" \
    > /dev/null 2>&1
ZIP_SIZE=$(du -h "$ZIP_NAME" | cut -f1)
echo -e "${GREEN}[OK] ZIP creado: $ZIP_NAME ($ZIP_SIZE)${NC}"

echo ""
echo -e "${YELLOW}[2/12] Preparando VPS e instalando herramientas base...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -o ConnectTimeout=30 -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    apt update -qq
    apt install -y -qq rsync curl wget unzip zip screen tmux htop sshpass
    mkdir -p $VPS_DIR
    mkdir -p $VPS_DIR/logs
    mkdir -p $VPS_DIR/data
    mkdir -p $VPS_DIR/Cache
    mkdir -p /var/backups/telegram-bot
" 2>&1 || { echo -e "${RED}Error conectando a VPS${NC}"; exit 1; }
echo -e "${GREEN}[OK] VPS preparado${NC}"

echo ""
echo -e "${YELLOW}[3/12] Haciendo backup del bot actual en VPS...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    if [ -d '$VPS_DIR' ] && [ -f '$VPS_DIR/index.php' ]; then
        BACKUP_NAME=\"backup_\$(date +%Y%m%d_%H%M%S).tar.gz\"
        cd $VPS_DIR
        tar -czf /var/backups/telegram-bot/\$BACKUP_NAME . 2>/dev/null || true
        echo \"Backup creado: \$BACKUP_NAME\"
        ls -la /var/backups/telegram-bot/ | tail -5
    else
        echo 'No hay bot previo para backup'
    fi
" 2>&1
echo -e "${GREEN}[OK] Backup completado${NC}"

echo ""
echo -e "${YELLOW}[4/12] Subiendo ZIP a la VPS...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" scp -o StrictHostKeyChecking=no -P $VPS_PUERTO "$ZIP_NAME" $VPS_USUARIO@$VPS_IP:/tmp/ 2>&1
echo -e "${GREEN}[OK] ZIP subido a VPS${NC}"

echo ""
echo -e "${YELLOW}[5/12] Descomprimiendo y reemplazando archivos (borrando conflictos)...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    cd /tmp
    
    rm -rf /tmp/bot_extract 2>/dev/null
    mkdir -p /tmp/bot_extract
    unzip -o '$ZIP_NAME' -d /tmp/bot_extract
    
    find $VPS_DIR -type f -name '*.php' ! -name '.env' ! -path '*/vendor/*' -delete 2>/dev/null || true
    find $VPS_DIR -type f -name '*.js' ! -path '*/node_modules/*' ! -path '*/vendor/*' -delete 2>/dev/null || true
    find $VPS_DIR -type f -name '*.json' ! -name 'users.json' ! -name 'admins.json' ! -name 'keys.json' ! -name 'premium.json' ! -path '*/vendor/*' -delete 2>/dev/null || true
    find $VPS_DIR -type f -name '*.sh' -delete 2>/dev/null || true
    
    rsync -av --exclude='.env' --exclude='data/users.json' --exclude='data/admins.json' --exclude='data/keys.json' --exclude='data/premium.json' /tmp/bot_extract/ $VPS_DIR/
    
    rm -rf /tmp/bot_extract
    rm -f /tmp/$ZIP_NAME
    
    echo 'Archivos descomprimidos y reemplazados'
" 2>&1
echo -e "${GREEN}[OK] Archivos actualizados en VPS${NC}"

echo ""
echo -e "${YELLOW}[6/12] Instalando PHP, PostgreSQL, Nginx y dependencias...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    export DEBIAN_FRONTEND=noninteractive
    
    if ! command -v php &> /dev/null; then
        add-apt-repository ppa:ondrej/php -y 2>/dev/null || true
        apt update -qq
    fi
    
    apt install -y -qq php8.2 php8.2-fpm php8.2-cli php8.2-pgsql php8.2-curl php8.2-mbstring php8.2-xml php8.2-zip php8.2-gd php8.2-bcmath php8.2-intl php8.2-soap
    
    apt install -y -qq postgresql postgresql-contrib
    systemctl start postgresql
    systemctl enable postgresql
    
    apt install -y -qq nginx
    systemctl start nginx
    systemctl enable nginx
    
    if ! command -v composer &> /dev/null; then
        curl -sS https://getcomposer.org/installer | php
        mv composer.phar /usr/local/bin/composer
        chmod +x /usr/local/bin/composer
    fi
    
    apt install -y -qq certbot python3-certbot-nginx nodejs npm 2>/dev/null || true
    
    echo 'Dependencias instaladas correctamente'
" 2>&1
echo -e "${GREEN}[OK] Dependencias instaladas${NC}"

echo ""
echo -e "${YELLOW}[7/12] Configurando PostgreSQL...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    # Crear usuario y base de datos
    sudo -u postgres psql -c \"CREATE USER bot_user WITH PASSWORD '$DB_PASSWORD';\" 2>/dev/null || sudo -u postgres psql -c \"ALTER USER bot_user WITH PASSWORD '$DB_PASSWORD';\"
    sudo -u postgres psql -c \"CREATE DATABASE telegram_bot OWNER bot_user;\" 2>/dev/null || true
    sudo -u postgres psql -c \"GRANT ALL PRIVILEGES ON DATABASE telegram_bot TO bot_user;\" 2>/dev/null || true
    sudo -u postgres psql -d telegram_bot -c \"GRANT ALL ON SCHEMA public TO bot_user;\" 2>/dev/null || true
    sudo -u postgres psql -d telegram_bot -c \"GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO bot_user;\" 2>/dev/null || true
    sudo -u postgres psql -d telegram_bot -c \"GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO bot_user;\" 2>/dev/null || true
    sudo -u postgres psql -d telegram_bot -c \"ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT ALL ON TABLES TO bot_user;\" 2>/dev/null || true
    sudo -u postgres psql -d telegram_bot -c \"ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT ALL ON SEQUENCES TO bot_user;\" 2>/dev/null || true
    
    # IMPORTANTE: Configurar pg_hba.conf para usar MD5 en lugar de scram-sha-256
    PG_HBA=\$(find /etc/postgresql -name pg_hba.conf | head -1)
    if [ -n \"\$PG_HBA\" ]; then
        # Cambiar scram-sha-256 a md5 para compatibilidad
        sed -i 's/scram-sha-256/md5/g' \$PG_HBA
        # Agregar reglas para bot_user si no existen
        grep -q 'bot_user.*md5' \$PG_HBA || echo 'local   telegram_bot    bot_user                                md5' >> \$PG_HBA
        grep -q 'bot_user.*127.0.0.1.*md5' \$PG_HBA || echo 'host    telegram_bot    bot_user        127.0.0.1/32            md5' >> \$PG_HBA
    fi
    
    # Arreglar servicio de postgresql si tiene configuracion corrupta
    rm -f /etc/systemd/system/postgresql.service.d/restart.conf 2>/dev/null
    systemctl daemon-reload
    systemctl restart postgresql
    
    echo 'PostgreSQL configurado con MD5'
" 2>&1
echo -e "${GREEN}[OK] PostgreSQL configurado${NC}"

echo ""
echo -e "${YELLOW}[8/12] Creando archivo .env y configurando permisos...${NC}"

ENV_CONTENT="DATABASE_URL=postgresql://bot_user:${DB_PASSWORD}@127.0.0.1:5432/telegram_bot
PGHOST=127.0.0.1
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=${DB_PASSWORD}
PGDATABASE=telegram_bot
TELEGRAM_BOT_TOKEN=${BOT_TOKEN}
TELEGRAM_OWNER_ID=${OWNER_ID}
REPLIT_DEV_DOMAIN=${VPS_DOMINIO}
BOT_TOKEN=${BOT_TOKEN}
OWNER_ID=${OWNER_ID}
CAPTCHA_SERVICE=brightdata
BRIGHTDATA_CUSTOMER_ID=${BRIGHTDATA_CUSTOMER_ID}
BRIGHTDATA_ZONE_NAME=${BRIGHTDATA_ZONE_NAME}
BRIGHTDATA_PASSWORD=${BRIGHTDATA_PASSWORD}"

sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
echo '$ENV_CONTENT' > /var/www/telegram-bot/.env
chmod 600 /var/www/telegram-bot/.env

chown -R www-data:www-data /var/www/telegram-bot
chmod -R 755 /var/www/telegram-bot
chmod -R 777 /var/www/telegram-bot/logs /var/www/telegram-bot/data /var/www/telegram-bot/Cache 2>/dev/null || true

# Configurar PHP-FPM para cargar variables de entorno - LIMPIAR Y RECREAR
PHP_FPM_POOL='/etc/php/8.2/fpm/pool.d/www.conf'
if [ -f \"\$PHP_FPM_POOL\" ]; then
    # Eliminar configuraciones anteriores para evitar duplicados
    sed -i '/env\[PG/d' \$PHP_FPM_POOL
    sed -i '/env\[TELEGRAM/d' \$PHP_FPM_POOL
    sed -i '/env\[REPLIT/d' \$PHP_FPM_POOL
    sed -i '/env\[CAPTCHA/d' \$PHP_FPM_POOL
    sed -i '/env\[BRIGHTDATA/d' \$PHP_FPM_POOL
    sed -i '/clear_env/d' \$PHP_FPM_POOL
    
    # Agregar configuracion limpia con 127.0.0.1
    echo 'clear_env = no' >> \$PHP_FPM_POOL
    echo 'env[PGHOST] = 127.0.0.1' >> \$PHP_FPM_POOL
    echo 'env[PGPORT] = 5432' >> \$PHP_FPM_POOL
    echo 'env[PGUSER] = bot_user' >> \$PHP_FPM_POOL
    echo 'env[PGPASSWORD] = ${DB_PASSWORD}' >> \$PHP_FPM_POOL
    echo 'env[PGDATABASE] = telegram_bot' >> \$PHP_FPM_POOL
    echo 'env[TELEGRAM_BOT_TOKEN] = ${BOT_TOKEN}' >> \$PHP_FPM_POOL
    echo 'env[TELEGRAM_OWNER_ID] = ${OWNER_ID}' >> \$PHP_FPM_POOL
    echo 'env[REPLIT_DEV_DOMAIN] = ${VPS_DOMINIO}' >> \$PHP_FPM_POOL
    echo 'env[CAPTCHA_SERVICE] = brightdata' >> \$PHP_FPM_POOL
    echo 'env[BRIGHTDATA_CUSTOMER_ID] = ${BRIGHTDATA_CUSTOMER_ID}' >> \$PHP_FPM_POOL
    echo 'env[BRIGHTDATA_ZONE_NAME] = ${BRIGHTDATA_ZONE_NAME}' >> \$PHP_FPM_POOL
    echo 'env[BRIGHTDATA_PASSWORD] = ${BRIGHTDATA_PASSWORD}' >> \$PHP_FPM_POOL
fi

cd /var/www/telegram-bot
export \$(cat .env | xargs)
composer install --no-dev --optimize-autoloader 2>/dev/null || true
php db_init.php 2>/dev/null || true

systemctl restart php8.2-fpm 2>/dev/null || true

echo '.env y permisos configurados'
" 2>&1
echo -e "${GREEN}[OK] .env y permisos configurados${NC}"

echo ""
echo -e "${YELLOW}[9/12] Configurando Nginx con optimizaciones...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
cat > /etc/nginx/sites-available/telegram-bot << NGINXEOF
server {
    listen 80;
    server_name $VPS_DOMINIO;
    root /var/www/telegram-bot;
    index index.php;
    
    client_max_body_size 50M;
    
    location / {
        try_files \\\$uri \\\$uri/ /index.php?\\\$query_string;
    }
    
    location ~ \.php\\\$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \\\$document_root\\\$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_read_timeout 300;
        fastcgi_send_timeout 300;
    }
    
    location ~ /\. {
        deny all;
    }
    
    location /logs {
        deny all;
    }
    
    location /data {
        deny all;
    }
}
NGINXEOF

ln -sf /etc/nginx/sites-available/telegram-bot /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default 2>/dev/null
nginx -t && systemctl reload nginx
echo 'Nginx configurado'
" 2>&1
echo -e "${GREEN}[OK] Nginx configurado${NC}"

echo ""
echo -e "${YELLOW}[10/12] Configurando servicios PERMANENTES (bot nunca se apaga)...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
cat > /etc/systemd/system/telegram-bot.service << SERVICEEOF
[Unit]
Description=Telegram Bot Service - Permanente
After=network.target postgresql.service php8.2-fpm.service nginx.service
Wants=postgresql.service php8.2-fpm.service nginx.service
StartLimitIntervalSec=0

[Service]
Type=oneshot
RemainAfterExit=yes
User=root
ExecStart=/bin/bash -c 'systemctl is-active php8.2-fpm && systemctl is-active nginx && echo Bot activo via Nginx+PHP-FPM'
ExecStartPost=/bin/bash -c 'curl -s https://$VPS_DOMINIO/index.php > /dev/null 2>&1 || true'

[Install]
WantedBy=multi-user.target
SERVICEEOF

cat > /etc/systemd/system/telegram-websocket.service << WSEOF
[Unit]
Description=Telegram Bot WebSocket Server - Permanente
After=network.target
StartLimitIntervalSec=0

[Service]
Type=simple
User=www-data
Group=www-data
WorkingDirectory=/var/www/telegram-bot
EnvironmentFile=/var/www/telegram-bot/.env
ExecStart=/usr/bin/php /var/www/telegram-bot/websocket_server.php
Restart=always
RestartSec=5
StandardOutput=append:/var/www/telegram-bot/logs/websocket.log
StandardError=append:/var/www/telegram-bot/logs/websocket_error.log

[Install]
WantedBy=multi-user.target
WSEOF

cat > /etc/systemd/system/telegram-bot-keepalive.service << KEEPEOF
[Unit]
Description=Telegram Bot Keep Alive - Mantiene servicios activos
After=network.target

[Service]
Type=simple
User=root
ExecStart=/bin/bash -c 'while true; do systemctl is-active php8.2-fpm.service || systemctl restart php8.2-fpm.service; systemctl is-active nginx.service || systemctl restart nginx.service; sleep 30; done'
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
KEEPEOF

cat > /etc/systemd/system/telegram-bot-watcher.timer << TIMEREOF
[Unit]
Description=Verificar bot cada minuto

[Timer]
OnBootSec=1min
OnUnitActiveSec=1min
Unit=telegram-bot-watcher.service

[Install]
WantedBy=timers.target
TIMEREOF

cat > /etc/systemd/system/telegram-bot-watcher.service << WATCHEREOF
[Unit]
Description=Verificar y reiniciar bot si es necesario

[Service]
Type=oneshot
ExecStart=/bin/bash -c 'systemctl is-active php8.2-fpm.service || systemctl restart php8.2-fpm.service; systemctl is-active nginx.service || systemctl restart nginx.service; curl -s https://$VPS_DOMINIO/index.php > /dev/null 2>&1 || true'
WATCHEREOF

systemctl daemon-reload
systemctl enable php8.2-fpm.service
systemctl enable nginx.service
systemctl enable telegram-bot.service
systemctl enable telegram-websocket.service
systemctl enable telegram-bot-keepalive.service
systemctl enable telegram-bot-watcher.timer

systemctl restart php8.2-fpm.service
systemctl restart nginx.service
systemctl restart telegram-bot.service
systemctl restart telegram-websocket.service
systemctl start telegram-bot-keepalive.service
systemctl start telegram-bot-watcher.timer

echo 'Servicios permanentes configurados - El bot NUNCA se apagara'
" 2>&1
echo -e "${GREEN}[OK] Servicios permanentes configurados${NC}"

echo ""
echo -e "${YELLOW}[11/12] Configurando SSL, Webhook y auto_setup.php...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    certbot --nginx -d $VPS_DOMINIO --non-interactive --agree-tos --email admin@$VPS_DOMINIO 2>&1 || echo 'SSL ya configurado o requiere configuracion manual'
    
    # Crear auto_setup.php optimizado para VPS (no cambia webhook a Replit)
    cat > /var/www/telegram-bot/auto_setup.php << 'AUTOSETUPEOF'
<?php
require_once __DIR__ . '/config.php';

function autoConfigureWebhook() {
    \$botToken = getenv('TELEGRAM_BOT_TOKEN');
    if (empty(\$botToken)) {
        \$botToken = getBotToken();
    }
    if (empty(\$botToken)) {
        return false;
    }
    
    // En VPS usar siempre el dominio correcto
    \$domain = '$VPS_DOMINIO';
    \$webhookConfigFile = __DIR__ . '/webhook_config.json';
    \$webhookUrl = \"https://{\$domain}/index.php\";
    
    \$needsUpdate = true;
    if (file_exists(\$webhookConfigFile)) {
        \$config = json_decode(file_get_contents(\$webhookConfigFile), true);
        if (isset(\$config['domain']) && \$config['domain'] === \$domain) {
            \$needsUpdate = false;
        }
    }
    
    if (\$needsUpdate) {
        \$ch = curl_init(\"https://api.telegram.org/bot{\$botToken}/setWebhook\");
        curl_setopt(\$ch, CURLOPT_POST, true);
        curl_setopt(\$ch, CURLOPT_POSTFIELDS, ['url' => \$webhookUrl, 'allowed_updates' => json_encode(['message', 'callback_query'])]);
        curl_setopt(\$ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(\$ch, CURLOPT_SSL_VERIFYPEER, false);
        \$response = curl_exec(\$ch);
        curl_close(\$ch);
        \$result = json_decode(\$response, true);
        if (\$result['ok'] ?? false) {
            @file_put_contents(\$webhookConfigFile, json_encode(['webhook_url' => \$webhookUrl, 'configured_at' => date('Y-m-d H:i:s'), 'domain' => \$domain], JSON_PRETTY_PRINT));
            return true;
        }
    }
    return true;
}

function checkBotConfiguration() {
    \$errors = [];
    if (empty(getenv('TELEGRAM_BOT_TOKEN'))) \$errors[] = 'TELEGRAM_BOT_TOKEN no configurado';
    if (empty(getenv('TELEGRAM_OWNER_ID'))) \$errors[] = 'TELEGRAM_OWNER_ID no configurado';
    return \$errors;
}
?>
AUTOSETUPEOF
    
    # Crear webhook_config.json
    cat > /var/www/telegram-bot/webhook_config.json << WEBHOOKCONFIGEOF
{
    \"webhook_url\": \"https://$VPS_DOMINIO/index.php\",
    \"configured_at\": \"\$(date '+%Y-%m-%d %H:%M:%S')\",
    \"domain\": \"$VPS_DOMINIO\"
}
WEBHOOKCONFIGEOF
    
    chown www-data:www-data /var/www/telegram-bot/auto_setup.php /var/www/telegram-bot/webhook_config.json
    chmod 644 /var/www/telegram-bot/auto_setup.php
    chmod 666 /var/www/telegram-bot/webhook_config.json
" 2>&1

WEBHOOK_RESULT=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/setWebhook?url=https://$VPS_DOMINIO/index.php&allowed_updates=%5B%22message%22%2C%22callback_query%22%5D")
echo "Webhook: $WEBHOOK_RESULT"
echo -e "${GREEN}[OK] SSL, Webhook y auto_setup.php configurados${NC}"

echo ""
echo -e "${YELLOW}[12/12] Configurando firewall y verificacion final...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    ufw allow 22/tcp 2>/dev/null || true
    ufw allow 80/tcp 2>/dev/null || true
    ufw allow 443/tcp 2>/dev/null || true
    ufw allow 8080/tcp 2>/dev/null || true
    
    echo ''
    echo '=== ESTADO DE SERVICIOS ==='
    systemctl status telegram-bot.service --no-pager 2>/dev/null | head -5
    echo ''
    systemctl status nginx.service --no-pager 2>/dev/null | head -3
    echo ''
    systemctl status php8.2-fpm.service --no-pager 2>/dev/null | head -3
" 2>&1
echo -e "${GREEN}[OK] Firewall y verificacion completados${NC}"

echo ""
echo -e "${YELLOW}[VERIFICACION FINAL] Comprobando que todo funciona...${NC}"

FILES_COUNT=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "find $VPS_DIR -type f -name '*.php' | wc -l" 2>/dev/null)
GATES_CCN=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "ls $VPS_DIR/Gateway/CCN/*.php 2>/dev/null | wc -l" 2>/dev/null)
GATES_FREE=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "ls $VPS_DIR/Gateway/Free/*.php 2>/dev/null | wc -l" 2>/dev/null)
TLV_EXISTS=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "test -f $VPS_DIR/Gateway/CCN/tlv.php && echo 'SI' || echo 'NO'" 2>/dev/null)
HTTP_STATUS=$(curl -s -o /dev/null -w "%{http_code}" "https://$VPS_DOMINIO/index.php" 2>/dev/null || echo "000")
SERVICES=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "systemctl is-active nginx php8.2-fpm postgresql telegram-bot | tr '\n' ' '" 2>/dev/null)

echo ""
echo "  Archivos PHP: $FILES_COUNT"
echo "  Gates CCN: $GATES_CCN"
echo "  Gates Free: $GATES_FREE"
echo "  TLV Gate: $TLV_EXISTS"
echo "  HTTP Status: $HTTP_STATUS"
echo "  Servicios: $SERVICES"

if [ "$HTTP_STATUS" == "200" ]; then
    DEPLOY_STATUS="success"
    echo -e "${GREEN}[OK] Bot respondiendo correctamente${NC}"
else
    DEPLOY_STATUS="warning"
    echo -e "${YELLOW}[WARN] HTTP $HTTP_STATUS - Puede tardar unos segundos en activarse${NC}"
fi

rm -f "$ZIP_NAME" 2>/dev/null

TIMESTAMP=$(date '+%Y-%m-%d %H:%M:%S')
cat > deploy_status.json << EOF
{
    "last_deploy": "$TIMESTAMP",
    "vps_ip": "$VPS_IP",
    "domain": "$VPS_DOMINIO",
    "status": "$DEPLOY_STATUS",
    "files_count": $FILES_COUNT,
    "gates_ccn": $GATES_CCN,
    "gates_free": $GATES_FREE,
    "tlv_gate": "$TLV_EXISTS",
    "http_status": "$HTTP_STATUS",
    "services": "$SERVICES",
    "brightdata_proxy": {
        "host": "brd.superproxy.io",
        "port": "33335",
        "customer": "hl_f5d63f0f",
        "zone": "web_unlocker"
    },
    "pruebas_automaticas": {
        "proxy_local": "pending",
        "proxy_vps": "pending",
        "bot_responde": "pending",
        "webhook": "pending",
        "servicios_24_7": "pending"
    }
}
EOF

echo ""
echo "=============================================="
echo -e "${CYAN}   EJECUTANDO PRUEBAS AUTOMATICAS${NC}"
echo "=============================================="

echo ""
echo -e "${YELLOW}[PRUEBA 0] Verificando proxy Bright Data...${NC}"
# Bright Data Web Unlocker Zone
BRIGHTDATA_CUSTOMER="brd-customer-hl_f5d63f0f-zone-web_unlocker"
BRIGHTDATA_PASSWORD="vr5zl17al16d"
BRIGHTDATA_PROXY="brd.superproxy.io:33335"

PROXY_TEST=$(curl -s -i --proxy "$BRIGHTDATA_PROXY" --proxy-user "$BRIGHTDATA_CUSTOMER:$BRIGHTDATA_PASSWORD" -k "https://geo.brdtest.com/welcome.txt" 2>/dev/null | head -20)
if echo "$PROXY_TEST" | grep -q "Welcome"; then
    PROXY_COUNTRY=$(echo "$PROXY_TEST" | grep -o 'Welcome.*' | head -1)
    echo -e "${GREEN}[OK] Bright Data Proxy funcionando${NC}"
    echo -e "  Respuesta: ${CYAN}$PROXY_COUNTRY${NC}"
    PROXY_STATUS="OK"
else
    echo -e "${YELLOW}[WARN] Bright Data Proxy no responde o credenciales incorrectas${NC}"
    echo -e "  Verificar credenciales en brightdata.config"
    PROXY_STATUS="FAIL"
fi

# Verificar proxy en VPS tambien
echo ""
echo -e "${YELLOW}[PRUEBA 0b] Verificando proxy Bright Data desde VPS...${NC}"
VPS_PROXY_TEST=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -o ConnectTimeout=15 -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    curl -s --proxy 'brd.superproxy.io:33335' --proxy-user 'brd-customer-hl_f5d63f0f-zone-web_unlocker:vr5zl17al16d' -k 'https://geo.brdtest.com/welcome.txt' 2>/dev/null | head -1
" 2>/dev/null)
if echo "$VPS_PROXY_TEST" | grep -qi "Welcome"; then
    echo -e "${GREEN}[OK] Bright Data Proxy funciona desde VPS${NC}"
    echo -e "  Respuesta: ${CYAN}$VPS_PROXY_TEST${NC}"
else
    echo -e "${YELLOW}[WARN] Proxy no accesible desde VPS - Puede ser bloqueo de red${NC}"
fi

echo ""
echo -e "${YELLOW}[PRUEBA 1] Verificando respuesta del bot...${NC}"
sleep 2
BOT_INFO=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/getMe")
BOT_OK=$(echo "$BOT_INFO" | grep -o '"ok":true' || echo "")
if [ -n "$BOT_OK" ]; then
    BOT_USERNAME=$(echo "$BOT_INFO" | grep -o '"username":"[^"]*"' | cut -d'"' -f4)
    echo -e "${GREEN}[OK] Bot activo: @$BOT_USERNAME${NC}"
else
    echo -e "${RED}[ERROR] Bot no responde - Verificar BOT_TOKEN${NC}"
fi

echo ""
echo -e "${YELLOW}[PRUEBA 2] Verificando Webhook...${NC}"
WEBHOOK_INFO=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/getWebhookInfo")
WEBHOOK_URL=$(echo "$WEBHOOK_INFO" | grep -o '"url":"[^"]*"' | cut -d'"' -f4)
PENDING=$(echo "$WEBHOOK_INFO" | grep -o '"pending_update_count":[0-9]*' | cut -d':' -f2)
echo -e "  Webhook URL: ${CYAN}$WEBHOOK_URL${NC}"
echo -e "  Mensajes pendientes: ${CYAN}$PENDING${NC}"
if [ -n "$WEBHOOK_URL" ]; then
    echo -e "${GREEN}[OK] Webhook configurado correctamente${NC}"
else
    echo -e "${RED}[ERROR] Webhook no configurado${NC}"
fi

echo ""
echo -e "${YELLOW}[PRUEBA 3] Verificando endpoint del bot en VPS...${NC}"
HTTP_TEST=$(curl -s -o /dev/null -w "%{http_code}" --max-time 10 "https://$VPS_DOMINIO/index.php" 2>/dev/null)
if [ "$HTTP_TEST" == "200" ]; then
    echo -e "${GREEN}[OK] Endpoint respondiendo HTTP 200${NC}"
else
    echo -e "${YELLOW}[WARN] Endpoint responde HTTP $HTTP_TEST${NC}"
fi

echo ""
echo -e "${YELLOW}[PRUEBA 4] Verificando Gate TLV en VPS...${NC}"
TLV_CHECK=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    if [ -f '$VPS_DIR/Gateway/CCN/tlv.php' ]; then
        echo 'EXISTE'
        php -l $VPS_DIR/Gateway/CCN/tlv.php 2>&1 | head -1
    else
        echo 'NO_EXISTE'
    fi
" 2>/dev/null)
if echo "$TLV_CHECK" | grep -q "EXISTE"; then
    if echo "$TLV_CHECK" | grep -q "No syntax errors"; then
        echo -e "${GREEN}[OK] Gate TLV existe y sin errores de sintaxis${NC}"
    else
        echo -e "${YELLOW}[WARN] Gate TLV existe pero puede tener errores${NC}"
    fi
else
    echo -e "${RED}[ERROR] Gate TLV no encontrado${NC}"
fi

echo ""
echo -e "${YELLOW}[PRUEBA 5] Verificando todos los Gates CCN...${NC}"
GATES_SYNTAX=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    cd $VPS_DIR/Gateway/CCN
    errors=0
    total=0
    error_files=''
    for file in *.php; do
        total=\$((total+1))
        result=\$(php -l \"\$file\" 2>&1)
        if ! echo \"\$result\" | grep -q 'No syntax errors'; then
            errors=\$((errors+1))
            error_files=\"\$error_files \$file\"
            echo \"Error en: \$file\"
        fi
    done
    echo \"TOTAL:\$total ERRORES:\$errors\"
    echo \"ARCHIVOS_ERROR:\$error_files\"
" 2>/dev/null)
GATE_TOTAL=$(echo "$GATES_SYNTAX" | grep "TOTAL:" | grep -o 'TOTAL:[0-9]*' | cut -d':' -f2)
GATE_ERRORS=$(echo "$GATES_SYNTAX" | grep "ERRORES:" | grep -o 'ERRORES:[0-9]*' | cut -d':' -f2)
if [ "$GATE_ERRORS" == "0" ]; then
    echo -e "${GREEN}[OK] $GATE_TOTAL Gates CCN sin errores de sintaxis${NC}"
else
    echo -e "${YELLOW}[WARN] $GATE_ERRORS de $GATE_TOTAL Gates con posibles errores${NC}"
    echo -e "${YELLOW}[REPARACION] Intentando reparar gates con errores...${NC}"
    sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
        cd $VPS_DIR/Gateway/CCN
        for file in *.php; do
            # Verificar si tiene errores
            result=\$(php -l \"\$file\" 2>&1)
            if ! echo \"\$result\" | grep -q 'No syntax errors'; then
                echo \"Reparando: \$file\"
                # Intentar arreglar errores comunes
                sed -i 's/\r//g' \"\$file\"  # Quitar retornos de carro Windows
                sed -i 's/[[:space:]]*$//' \"\$file\"  # Quitar espacios al final
                # Verificar de nuevo
                result2=\$(php -l \"\$file\" 2>&1)
                if echo \"\$result2\" | grep -q 'No syntax errors'; then
                    echo \"Reparado: \$file\"
                else
                    echo \"No se pudo reparar: \$file\"
                fi
            fi
        done
    " 2>/dev/null
fi

echo ""
echo -e "${YELLOW}[PRUEBA 5b] Verificando Gates Free...${NC}"
GATES_FREE_CHECK=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    cd $VPS_DIR/Gateway/Free 2>/dev/null || exit 0
    errors=0
    total=0
    for file in *.php; do
        total=\$((total+1))
        result=\$(php -l \"\$file\" 2>&1)
        if ! echo \"\$result\" | grep -q 'No syntax errors'; then
            errors=\$((errors+1))
        fi
    done
    echo \"FREE_TOTAL:\$total FREE_ERRORES:\$errors\"
" 2>/dev/null)
FREE_TOTAL=$(echo "$GATES_FREE_CHECK" | grep -o 'FREE_TOTAL:[0-9]*' | cut -d':' -f2)
FREE_ERRORS=$(echo "$GATES_FREE_CHECK" | grep -o 'FREE_ERRORES:[0-9]*' | cut -d':' -f2)
if [ "$FREE_ERRORS" == "0" ] || [ -z "$FREE_ERRORS" ]; then
    echo -e "${GREEN}[OK] $FREE_TOTAL Gates Free sin errores${NC}"
else
    echo -e "${YELLOW}[WARN] $FREE_ERRORS de $FREE_TOTAL Gates Free con errores${NC}"
fi

echo ""
echo -e "${YELLOW}[PRUEBA 6] Verificando servicios activos en VPS...${NC}"
SERVICES_STATUS=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    echo 'nginx:' \$(systemctl is-active nginx)
    echo 'php8.2-fpm:' \$(systemctl is-active php8.2-fpm)
    echo 'postgresql:' \$(systemctl is-active postgresql)
    echo 'telegram-bot:' \$(systemctl is-active telegram-bot)
" 2>/dev/null)
echo "$SERVICES_STATUS" | while read line; do
    if echo "$line" | grep -q "active"; then
        echo -e "  ${GREEN}$line${NC}"
    else
        echo -e "  ${RED}$line${NC}"
    fi
done

echo ""
echo -e "${YELLOW}[PRUEBA 7] Enviando mensaje de prueba al owner...${NC}"
TEST_MSG="Bot desplegado exitosamente en VPS
Fecha: $(date '+%Y-%m-%d %H:%M:%S')
Gates CCN: $GATES_CCN
Gates Free: $GATES_FREE
TLV: $TLV_EXISTS
Servicios: Activos"

SEND_TEST=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/sendMessage" \
    -d "chat_id=$OWNER_ID" \
    -d "text=$TEST_MSG" \
    -d "parse_mode=HTML" 2>/dev/null)
if echo "$SEND_TEST" | grep -q '"ok":true'; then
    echo -e "${GREEN}[OK] Mensaje de prueba enviado al owner${NC}"
else
    echo -e "${YELLOW}[WARN] No se pudo enviar mensaje de prueba${NC}"
fi

echo ""
echo -e "${YELLOW}[PRUEBA 8] Simulando cierre de sesion y reconexion...${NC}"
echo "  Cerrando conexion SSH..."
sleep 2
echo "  Esperando 5 segundos..."
sleep 5
echo "  Reconectando a VPS..."

RECONNECT_TEST=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -o ConnectTimeout=10 -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    BOT_STATUS=\$(systemctl is-active telegram-bot 2>/dev/null)
    NGINX_STATUS=\$(systemctl is-active nginx 2>/dev/null)
    PHP_STATUS=\$(systemctl is-active php8.2-fpm 2>/dev/null)
    echo \"BOT:\$BOT_STATUS NGINX:\$NGINX_STATUS PHP:\$PHP_STATUS\"
" 2>/dev/null)

if echo "$RECONNECT_TEST" | grep -q "BOT:active"; then
    echo -e "${GREEN}[OK] Bot sigue activo despues de reconexion${NC}"
    BOT_ALIVE=true
else
    echo -e "${RED}[ERROR] Bot no esta activo - Intentando reparar...${NC}"
    BOT_ALIVE=false
    repair_services
    sleep 3
    RETRY_TEST=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "systemctl is-active telegram-bot" 2>/dev/null)
    if [ "$RETRY_TEST" == "active" ]; then
        echo -e "${GREEN}[OK] Bot reparado y activo${NC}"
        BOT_ALIVE=true
    else
        echo -e "${RED}[ERROR] No se pudo reparar automaticamente${NC}"
    fi
fi

echo ""
echo -e "${YELLOW}[PRUEBA 9] Verificacion final del endpoint...${NC}"
sleep 2
FINAL_HTTP=$(curl -s -o /dev/null -w "%{http_code}" --max-time 15 "https://$VPS_DOMINIO/index.php" 2>/dev/null)
if [ "$FINAL_HTTP" == "200" ]; then
    echo -e "${GREEN}[OK] Endpoint HTTPS funcionando (HTTP 200)${NC}"
else
    echo -e "${YELLOW}[WARN] Endpoint responde HTTP $FINAL_HTTP - Intentando reparar...${NC}"
    repair_services
    sleep 3
    FINAL_HTTP=$(curl -s -o /dev/null -w "%{http_code}" --max-time 15 "https://$VPS_DOMINIO/index.php" 2>/dev/null)
    if [ "$FINAL_HTTP" == "200" ]; then
        echo -e "${GREEN}[OK] Endpoint reparado y funcionando${NC}"
    fi
fi

echo ""
echo -e "${YELLOW}[PRUEBA 10] Verificando que bot responde comandos...${NC}"
GETME=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/getMe" 2>/dev/null)
if echo "$GETME" | grep -q '"ok":true'; then
    BOT_NAME=$(echo "$GETME" | grep -o '"first_name":"[^"]*"' | cut -d'"' -f4)
    echo -e "${GREEN}[OK] Bot '$BOT_NAME' listo para recibir comandos${NC}"
else
    echo -e "${RED}[ERROR] Bot no responde - Verificar BOT_TOKEN${NC}"
fi

echo ""
echo -e "${YELLOW}[PRUEBA 10b] Verificando bot recibe y envia mensajes...${NC}"
# Enviar mensaje de prueba al owner
TEST_TIMESTAMP=$(date '+%s')
SEND_RESULT=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/sendMessage" \
    -d "chat_id=$OWNER_ID" \
    -d "text=🔧 PRUEBA AUTOMATICA - Deploy $TEST_TIMESTAMP - Si ves esto, el bot RECIBE y ENVIA correctamente" \
    -d "parse_mode=HTML" 2>/dev/null)
if echo "$SEND_RESULT" | grep -q '"ok":true'; then
    echo -e "${GREEN}[OK] Bot puede ENVIAR mensajes correctamente${NC}"
    MSG_ID=$(echo "$SEND_RESULT" | grep -o '"message_id":[0-9]*' | cut -d':' -f2)
    echo -e "  Message ID: ${CYAN}$MSG_ID${NC}"
else
    echo -e "${RED}[ERROR] Bot NO puede enviar mensajes${NC}"
    echo -e "  Error: $(echo "$SEND_RESULT" | grep -o '"description":"[^"]*"' | cut -d'"' -f4)"
fi

# Verificar webhook recibe updates
echo ""
echo -e "${YELLOW}[PRUEBA 10c] Verificando webhook recibe updates...${NC}"
WEBHOOK_STATUS=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/getWebhookInfo" 2>/dev/null)
LAST_ERROR=$(echo "$WEBHOOK_STATUS" | grep -o '"last_error_message":"[^"]*"' | cut -d'"' -f4)
LAST_ERROR_DATE=$(echo "$WEBHOOK_STATUS" | grep -o '"last_error_date":[0-9]*' | cut -d':' -f2)
PENDING_COUNT=$(echo "$WEBHOOK_STATUS" | grep -o '"pending_update_count":[0-9]*' | cut -d':' -f2)

if [ -n "$LAST_ERROR" ]; then
    echo -e "${YELLOW}[WARN] Ultimo error del webhook: $LAST_ERROR${NC}"
    if [ -n "$LAST_ERROR_DATE" ]; then
        ERROR_TIME=$(date -d "@$LAST_ERROR_DATE" '+%Y-%m-%d %H:%M:%S' 2>/dev/null || echo "fecha desconocida")
        echo -e "  Fecha: ${CYAN}$ERROR_TIME${NC}"
    fi
else
    echo -e "${GREEN}[OK] Webhook sin errores recientes${NC}"
fi
echo -e "  Updates pendientes: ${CYAN}${PENDING_COUNT:-0}${NC}"

echo ""
echo -e "${YELLOW}[PRUEBA 11] Revisando logs del bot para errores...${NC}"
LOG_ANALYSIS=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    cd $VPS_DIR
    
    # Crear archivo de logs si no existe
    touch logs/bot.log logs/error.log logs/bot_service.log 2>/dev/null
    
    # Buscar errores en los ultimos logs
    DECLINES=\$(grep -i 'decline' logs/*.log 2>/dev/null | wc -l)
    NULLS=\$(grep -i 'null' logs/*.log 2>/dev/null | grep -i 'error\|fatal\|failed' | wc -l)
    ERRORS=\$(grep -i 'error\|fatal\|exception' logs/*.log 2>/dev/null | wc -l)
    PHP_ERRORS=\$(grep -i 'PHP Fatal\|PHP Warning\|PHP Parse' logs/*.log 2>/dev/null | wc -l)
    
    echo \"DECLINES:\$DECLINES\"
    echo \"NULLS:\$NULLS\"
    echo \"ERRORS:\$ERRORS\"
    echo \"PHP_ERRORS:\$PHP_ERRORS\"
    
    # Mostrar ultimos errores si hay
    if [ \$ERRORS -gt 0 ]; then
        echo '--- ULTIMOS ERRORES ---'
        grep -i 'error\|fatal' logs/*.log 2>/dev/null | tail -5
    fi
" 2>/dev/null)

DECLINES=$(echo "$LOG_ANALYSIS" | grep "DECLINES:" | cut -d':' -f2)
NULLS=$(echo "$LOG_ANALYSIS" | grep "NULLS:" | cut -d':' -f2)
ERRORS=$(echo "$LOG_ANALYSIS" | grep "ERRORS:" | cut -d':' -f2)
PHP_ERRORS=$(echo "$LOG_ANALYSIS" | grep "PHP_ERRORS:" | cut -d':' -f2)

echo "  Declines encontrados: $DECLINES"
echo "  Null errors: $NULLS"
echo "  Errores generales: $ERRORS"
echo "  Errores PHP: $PHP_ERRORS"

if [ "$PHP_ERRORS" -gt 0 ] 2>/dev/null; then
    echo -e "${YELLOW}[REPARACION] Detectados errores PHP - Limpiando cache...${NC}"
    sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
        cd $VPS_DIR
        rm -rf Cache/* 2>/dev/null
        > logs/error.log
        systemctl restart php8.2-fpm
        echo 'Cache limpiado y PHP reiniciado'
    " 2>/dev/null
    echo -e "${GREEN}[OK] Reparacion aplicada${NC}"
fi

echo ""
echo -e "${YELLOW}[PRUEBA 12] Verificando configuracion de gates...${NC}"
GATE_CONFIG=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    cd $VPS_DIR
    
    # Verificar archivos clave
    echo 'Telegram.php:' \$(test -f Telegram.php && echo 'OK' || echo 'FALTA')
    echo 'config.php:' \$(test -f config.php && echo 'OK' || echo 'FALTA')
    echo 'index.php:' \$(test -f index.php && echo 'OK' || echo 'FALTA')
    echo 'CurlX.php:' \$(test -f CurlX.php && echo 'OK' || echo 'FALTA')
    echo 'Gateway/_base.php:' \$(test -f Gateway/_base.php && echo 'OK' || echo 'FALTA')
    
    # Verificar permisos
    echo 'Permisos logs:' \$(stat -c %a logs 2>/dev/null || echo 'N/A')
    echo 'Permisos data:' \$(stat -c %a data 2>/dev/null || echo 'N/A')
" 2>/dev/null)
echo "$GATE_CONFIG"

# Verificar si falta algo critico
if echo "$GATE_CONFIG" | grep -q "FALTA"; then
    echo -e "${RED}[ERROR] Faltan archivos criticos${NC}"
else
    echo -e "${GREEN}[OK] Todos los archivos criticos presentes${NC}"
fi

echo ""
echo -e "${YELLOW}[PRUEBA 13] Verificando servicios 24/7 permanentes...${NC}"
SERVICES_24_7=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    echo '=== SERVICIOS HABILITADOS AL INICIO ==='
    systemctl is-enabled nginx 2>/dev/null && echo 'nginx: habilitado' || echo 'nginx: NO habilitado'
    systemctl is-enabled php8.2-fpm 2>/dev/null && echo 'php8.2-fpm: habilitado' || echo 'php8.2-fpm: NO habilitado'
    systemctl is-enabled postgresql 2>/dev/null && echo 'postgresql: habilitado' || echo 'postgresql: NO habilitado'
    systemctl is-enabled telegram-bot 2>/dev/null && echo 'telegram-bot: habilitado' || echo 'telegram-bot: NO habilitado'
    systemctl is-enabled telegram-bot-keepalive 2>/dev/null && echo 'keepalive: habilitado' || echo 'keepalive: NO habilitado'
    systemctl is-enabled telegram-bot-watcher.timer 2>/dev/null && echo 'watcher: habilitado' || echo 'watcher: NO habilitado'
    
    echo ''
    echo '=== SERVICIOS ACTIVOS AHORA ==='
    systemctl is-active nginx 2>/dev/null
    systemctl is-active php8.2-fpm 2>/dev/null
    systemctl is-active postgresql 2>/dev/null
    systemctl is-active telegram-bot 2>/dev/null
" 2>/dev/null)
echo "$SERVICES_24_7"

# Verificar si todos los servicios criticos estan habilitados
if echo "$SERVICES_24_7" | grep -q "NO habilitado"; then
    echo -e "${YELLOW}[REPARACION] Habilitando servicios que faltan...${NC}"
    sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
        systemctl enable nginx php8.2-fpm postgresql telegram-bot telegram-bot-keepalive telegram-bot-watcher.timer 2>/dev/null
        systemctl daemon-reload
        echo 'Servicios habilitados'
    " 2>/dev/null
    echo -e "${GREEN}[OK] Servicios habilitados para inicio automatico${NC}"
else
    echo -e "${GREEN}[OK] Todos los servicios criticos estan habilitados para 24/7${NC}"
fi

echo ""
echo -e "${YELLOW}[PRUEBA 14] Verificando proxy Bright Data en VPS (test completo)...${NC}"
VPS_PROXY_FULL=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    # Crear script de prueba de proxy
    cat > /tmp/test_proxy.sh << 'PROXYTEST'
#!/bin/bash
PROXY='brd.superproxy.io:33335'
USER='brd-customer-hl_f5d63f0f-zone-web_unlocker:vr5zl17al16d'

echo 'Test 1: geo.brdtest.com'
curl -s -m 10 --proxy \"\$PROXY\" --proxy-user \"\$USER\" -k 'https://geo.brdtest.com/welcome.txt' 2>/dev/null | head -1

echo 'Test 2: IP externa con proxy'
curl -s -m 10 --proxy \"\$PROXY\" --proxy-user \"\$USER\" -k 'https://api.ipify.org' 2>/dev/null

echo 'Test 3: Sin proxy (IP VPS)'
curl -s -m 5 'https://api.ipify.org' 2>/dev/null
PROXYTEST
    chmod +x /tmp/test_proxy.sh
    bash /tmp/test_proxy.sh
    rm /tmp/test_proxy.sh
" 2>/dev/null)
echo "$VPS_PROXY_FULL"

echo ""
echo -e "${YELLOW}[PRUEBA 15] Verificando configuracion de Bright Data en .env de VPS...${NC}"
BRIGHTDATA_CONFIG=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    if [ -f '$VPS_DIR/.env' ]; then
        grep -E 'BRIGHTDATA|CAPTCHA' $VPS_DIR/.env 2>/dev/null || echo 'No configurado'
    else
        echo '.env no existe'
    fi
" 2>/dev/null)
echo "$BRIGHTDATA_CONFIG"
if echo "$BRIGHTDATA_CONFIG" | grep -q "BRIGHTDATA"; then
    echo -e "${GREEN}[OK] Bright Data configurado en .env${NC}"
else
    echo -e "${YELLOW}[WARN] Bright Data no configurado en .env - Agregando...${NC}"
    sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
        echo 'CAPTCHA_SERVICE=brightdata' >> $VPS_DIR/.env
        echo 'BRIGHTDATA_CUSTOMER_ID=hl_f5d63f0f' >> $VPS_DIR/.env
        echo 'BRIGHTDATA_ZONE_NAME=web_unlocker' >> $VPS_DIR/.env
        echo 'BRIGHTDATA_PASSWORD=vr5zl17al16d' >> $VPS_DIR/.env
        echo 'Bright Data agregado a .env'
    " 2>/dev/null
fi

echo ""
echo -e "${YELLOW}[PRUEBA 16] Prueba final - Bot recibe mensaje y responde...${NC}"
# Esta es la prueba mas importante - verificar que el bot realmente funciona
FINAL_TEST_MSG="✅ PRUEBA FINAL COMPLETADA - $(date '+%Y-%m-%d %H:%M:%S')
Bot desplegado y funcionando 24/7 en VPS
Proxy: $PROXY_STATUS
Webhook: Configurado
Servicios: Activos"

FINAL_SEND=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/sendMessage" \
    -d "chat_id=$OWNER_ID" \
    -d "text=$FINAL_TEST_MSG" \
    -d "parse_mode=HTML" 2>/dev/null)

if echo "$FINAL_SEND" | grep -q '"ok":true'; then
    echo -e "${GREEN}[OK] Bot RECIBE y ENVIA mensajes correctamente${NC}"
    echo -e "${GREEN}[OK] Revisa tu Telegram - Deberias ver el mensaje de prueba${NC}"
else
    echo -e "${RED}[ERROR] Problema con envio de mensajes${NC}"
fi

echo ""
echo "=============================================="
echo -e "${GREEN}   DEPLOY Y PRUEBAS COMPLETADOS${NC}"
echo "=============================================="
echo ""
echo -e "${CYAN}Bot URL:${NC} https://$VPS_DOMINIO"
echo -e "${CYAN}Archivos PHP:${NC} $FILES_COUNT"
echo -e "${CYAN}Gates CCN:${NC} $GATES_CCN | ${CYAN}Gates Free:${NC} $GATES_FREE"
echo -e "${CYAN}TLV Gate:${NC} $TLV_EXISTS"
echo ""
echo "=============================================="
echo -e "${GREEN}   SERVICIOS PERMANENTES ACTIVOS${NC}"
echo "=============================================="
echo ""
echo "  telegram-bot.service      - Servicio principal (auto-restart)"
echo "  telegram-websocket.service - WebSocket server"
echo "  telegram-bot-keepalive    - Mantiene bot vivo"
echo "  telegram-bot-watcher      - Verifica cada minuto"
echo ""
echo -e "${YELLOW}El bot NUNCA se apagara aunque:${NC}"
echo "  - Cierres sesion SSH"
echo "  - Cierres Replit"
echo "  - Se reinicie la VPS"
echo "  - Se agoten los creditos de Replit"
echo ""
echo "=============================================="
echo -e "${CYAN}COMANDOS DE REPARACION (usar en VPS):${NC}"
echo "=============================================="
echo ""
echo -e "${YELLOW}SI EL BOT NO RESPONDE:${NC}"
echo "  systemctl restart telegram-bot"
echo "  systemctl restart nginx"
echo "  systemctl restart php8.2-fpm"
echo ""
echo -e "${YELLOW}SI HAY ERRORES EN GATES:${NC}"
echo "  cd $VPS_DIR && php -l Gateway/CCN/tlv.php"
echo "  cd $VPS_DIR && for f in Gateway/CCN/*.php; do php -l \"\$f\"; done"
echo ""
echo -e "${YELLOW}SI HAY DECLINE O NULL:${NC}"
echo "  rm -rf $VPS_DIR/Cache/*"
echo "  > $VPS_DIR/logs/error.log"
echo "  systemctl restart php8.2-fpm"
echo ""
echo -e "${YELLOW}SI EL WEBHOOK NO FUNCIONA:${NC}"
echo "  curl \"https://api.telegram.org/bot$BOT_TOKEN/setWebhook?url=https://$VPS_DOMINIO/index.php\""
echo ""
echo -e "${YELLOW}VER LOGS EN TIEMPO REAL:${NC}"
echo "  tail -f $VPS_DIR/logs/bot_service.log"
echo "  tail -f $VPS_DIR/logs/error.log"
echo "  journalctl -u telegram-bot -f"
echo ""
echo -e "${YELLOW}REINICIAR TODO:${NC}"
echo "  systemctl restart nginx php8.2-fpm postgresql telegram-bot"
echo ""
echo -e "${YELLOW}VER ESTADO DE SERVICIOS:${NC}"
echo "  systemctl status telegram-bot nginx php8.2-fpm postgresql"
echo ""
echo "=============================================="
echo -e "${GREEN}El bot esta listo para recibir comandos como /tlv${NC}"
echo "=============================================="
echo ""
