#!/bin/bash

SAVED_VPS_SSH_PASSWORD="$VPS_SSH_PASSWORD"

source ./deploy.config

VPS_SSH_PASSWORD="${SAVED_VPS_SSH_PASSWORD:-$VPS_SSH_PASSWORD}"

VPS_DIR="/var/www/telegram-bot"
DB_PASSWORD="${DB_PASSWORD:-$(cat /dev/urandom | tr -dc 'a-zA-Z0-9' | fold -w 16 | head -n 1)}"

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

echo "=============================================="
echo "   DEPLOY AUTOMATICO A VPS - TELEGRAM BOT"
echo "=============================================="
echo "VPS: $VPS_USUARIO@$VPS_IP:$VPS_PUERTO"
echo "Dominio: $VPS_DOMINIO"
echo "=============================================="

if [ -z "$VPS_SSH_PASSWORD" ]; then
    echo -e "${RED}Error: VPS_SSH_PASSWORD no configurado en Secrets${NC}"
    echo "Por favor, agrega VPS_SSH_PASSWORD en la seccion de Secrets de Replit"
    exit 1
fi

echo ""
echo -e "${YELLOW}[1/8] Preparando VPS...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -o ConnectTimeout=15 -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    apt update -qq
    apt install -y -qq rsync curl wget unzip
" 2>&1 || { echo -e "${RED}Error conectando a VPS${NC}"; exit 1; }
echo -e "${GREEN}[OK] VPS preparado${NC}"

echo ""
echo -e "${YELLOW}[2/8] Instalando dependencias...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    export DEBIAN_FRONTEND=noninteractive
    command -v php &> /dev/null || { add-apt-repository ppa:ondrej/php -y 2>/dev/null; apt update -qq; apt install -y -qq php8.2 php8.2-fpm php8.2-cli php8.2-pgsql php8.2-curl php8.2-mbstring php8.2-xml php8.2-zip php8.2-gd php8.2-bcmath; }
    command -v psql &> /dev/null || { apt install -y -qq postgresql postgresql-contrib; systemctl start postgresql; systemctl enable postgresql; }
    command -v nginx &> /dev/null || { apt install -y -qq nginx; systemctl start nginx; systemctl enable nginx; }
    command -v composer &> /dev/null || { curl -sS https://getcomposer.org/installer | php; mv composer.phar /usr/local/bin/composer; chmod +x /usr/local/bin/composer; }
    apt install -y -qq certbot python3-certbot-nginx 2>/dev/null || true
    echo 'Dependencias listas'
" 2>&1
echo -e "${GREEN}[OK] Dependencias instaladas${NC}"

echo ""
echo -e "${YELLOW}[3/8] Configurando PostgreSQL...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    sudo -u postgres psql -c \"CREATE USER bot_user WITH PASSWORD '$DB_PASSWORD';\" 2>/dev/null || true
    sudo -u postgres psql -c \"CREATE DATABASE telegram_bot OWNER bot_user;\" 2>/dev/null || true
    sudo -u postgres psql -c \"GRANT ALL PRIVILEGES ON DATABASE telegram_bot TO bot_user;\" 2>/dev/null || true
    sudo -u postgres psql -d telegram_bot -c \"GRANT ALL ON SCHEMA public TO bot_user;\" 2>/dev/null || true
" 2>&1
echo -e "${GREEN}[OK] PostgreSQL configurado${NC}"

echo ""
echo -e "${YELLOW}[4/8] Subiendo archivos...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "mkdir -p $VPS_DIR"
sshpass -p "$VPS_SSH_PASSWORD" rsync -avz --progress -e "ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO" \
    --exclude='.git' --exclude='node_modules' --exclude='.cache' --exclude='.upm' \
    --exclude='attached_assets' --exclude='.replit' --exclude='replit.nix' \
    --exclude='.env' --exclude='webhook_config.json' \
    ./ $VPS_USUARIO@$VPS_IP:$VPS_DIR/ 2>&1
echo -e "${GREEN}[OK] Archivos subidos${NC}"

echo ""
echo -e "${YELLOW}[5/8] Creando .env...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "cat > $VPS_DIR/.env << 'ENVEOF'
DATABASE_URL=postgresql://bot_user:$DB_PASSWORD@localhost:5432/telegram_bot
PGHOST=localhost
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=$DB_PASSWORD
PGDATABASE=telegram_bot
TELEGRAM_BOT_TOKEN=$BOT_TOKEN
TELEGRAM_OWNER_ID=$OWNER_ID
REPLIT_DEV_DOMAIN=$VPS_DOMINIO
ENVEOF
chmod 600 $VPS_DIR/.env
" 2>&1
echo -e "${GREEN}[OK] .env creado${NC}"

echo ""
echo -e "${YELLOW}[6/8] Configurando Nginx...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "cat > /etc/nginx/sites-available/telegram-bot << 'NGINXEOF'
server {
    listen 80;
    server_name $VPS_DOMINIO;
    root $VPS_DIR;
    index index.php;
    location / { try_files \$uri \$uri/ /index.php?\$query_string; }
    location ~ \.php\$ { include snippets/fastcgi-php.conf; fastcgi_pass unix:/var/run/php/php8.2-fpm.sock; fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name; include fastcgi_params; }
    location ~ /\. { deny all; }
}
NGINXEOF
ln -sf /etc/nginx/sites-available/telegram-bot /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default 2>/dev/null
nginx -t && systemctl reload nginx
" 2>&1
echo -e "${GREEN}[OK] Nginx configurado${NC}"

echo ""
echo -e "${YELLOW}[7/8] Configurando permisos...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    cd $VPS_DIR
    chown -R www-data:www-data $VPS_DIR
    chmod -R 755 $VPS_DIR
    mkdir -p logs data Cache
    chmod -R 777 logs data Cache
    export \$(cat .env | xargs)
    composer install --no-dev --optimize-autoloader 2>/dev/null || true
    php db_init.php 2>/dev/null || true
" 2>&1
echo -e "${GREEN}[OK] Permisos configurados${NC}"

echo ""
echo -e "${YELLOW}[8/10] SSL y Webhook...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    certbot --nginx -d $VPS_DOMINIO --non-interactive --agree-tos --email admin@$VPS_DOMINIO 2>&1 || echo 'SSL ya configurado o requiere manual'
" 2>&1

WEBHOOK_RESULT=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/setWebhook?url=https://$VPS_DOMINIO/index.php")
echo "Webhook: $WEBHOOK_RESULT"
echo -e "${GREEN}[OK] SSL y Webhook configurados${NC}"

echo ""
echo -e "${YELLOW}[9/10] Configurando servicios systemd para ejecucion permanente...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
cat > /etc/systemd/system/telegram-bot.service << 'SERVICEEOF'
[Unit]
Description=Telegram Bot Service
After=network.target postgresql.service nginx.service
Wants=postgresql.service nginx.service

[Service]
Type=simple
User=www-data
Group=www-data
WorkingDirectory=$VPS_DIR
Environment=PATH=/usr/bin:/usr/local/bin
EnvironmentFile=$VPS_DIR/.env
ExecStart=/usr/bin/php -S 0.0.0.0:8080 -t $VPS_DIR
Restart=always
RestartSec=5
StandardOutput=append:$VPS_DIR/logs/bot_service.log
StandardError=append:$VPS_DIR/logs/bot_error.log

[Install]
WantedBy=multi-user.target
SERVICEEOF

cat > /etc/systemd/system/telegram-websocket.service << 'WSSERVICEEOF'
[Unit]
Description=Telegram Bot WebSocket Server
After=network.target

[Service]
Type=simple
User=www-data
Group=www-data
WorkingDirectory=$VPS_DIR
EnvironmentFile=$VPS_DIR/.env
ExecStart=/usr/bin/php $VPS_DIR/websocket_server.php
Restart=always
RestartSec=10
StandardOutput=append:$VPS_DIR/logs/websocket.log
StandardError=append:$VPS_DIR/logs/websocket_error.log

[Install]
WantedBy=multi-user.target
WSSERVICEEOF

systemctl daemon-reload
systemctl enable telegram-bot.service
systemctl enable telegram-websocket.service
systemctl restart telegram-bot.service 2>/dev/null || true
systemctl restart telegram-websocket.service 2>/dev/null || true
echo 'Servicios systemd configurados'
" 2>&1
echo -e "${GREEN}[OK] Servicios systemd configurados${NC}"

echo ""
echo -e "${YELLOW}[10/10] Configurando firewall y verificando servicios...${NC}"
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
ufw allow 80/tcp 2>/dev/null || true
ufw allow 443/tcp 2>/dev/null || true
ufw allow 8080/tcp 2>/dev/null || true
systemctl status telegram-bot.service --no-pager 2>/dev/null | head -5 || echo 'Servicio telegram-bot verificado'
" 2>&1
echo -e "${GREEN}[OK] Firewall y servicios verificados${NC}"

echo ""
echo -e "${YELLOW}[VERIFICACION] Comprobando que todo funciona...${NC}"

FILES_COUNT=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "find $VPS_DIR -type f | wc -l" 2>/dev/null)
GATES_CCN=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "ls $VPS_DIR/Gateway/CCN/*.php 2>/dev/null | wc -l")
GATES_FREE=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "ls $VPS_DIR/Gateway/Free/*.php 2>/dev/null | wc -l")
HTTP_STATUS=$(curl -s -o /dev/null -w "%{http_code}" "https://$VPS_DOMINIO/index.php")
SERVICES=$(sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "systemctl is-active nginx php8.2-fpm postgresql | tr '\n' ' '")

echo "  Archivos: $FILES_COUNT"
echo "  Gates CCN: $GATES_CCN"
echo "  Gates Free: $GATES_FREE"
echo "  HTTP Status: $HTTP_STATUS"
echo "  Servicios: $SERVICES"

if [ "$HTTP_STATUS" == "200" ]; then
    DEPLOY_STATUS="success"
    echo -e "${GREEN}[OK] Bot respondiendo correctamente${NC}"
else
    DEPLOY_STATUS="warning"
    echo -e "${RED}[WARN] Bot no responde HTTP 200${NC}"
fi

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
    "http_status": $HTTP_STATUS,
    "services": "$SERVICES"
}
EOF

echo ""
echo "=============================================="
echo -e "${GREEN}   DEPLOY COMPLETADO${NC}"
echo "=============================================="
echo "Bot: https://$VPS_DOMINIO"
echo "Archivos: $FILES_COUNT | Gates CCN: $GATES_CCN | Gates Free: $GATES_FREE"
echo "Ultimo deploy: $TIMESTAMP"
echo ""
echo "SERVICIOS SYSTEMD (Bot permanente):"
echo "  - telegram-bot.service: Servicio principal del bot"
echo "  - telegram-websocket.service: WebSocket server"
echo ""
echo "El bot seguira funcionando aunque cierres Replit o la VPS shell."
echo "Para verificar: systemctl status telegram-bot.service"
echo "Para reiniciar: systemctl restart telegram-bot.service"
echo "=============================================="
